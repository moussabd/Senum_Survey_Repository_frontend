<?php

namespace App\Http\Controllers;

use App\Models\Enquete;
use App\Models\Etablissement;
use App\Models\Fournisseur;
use App\Http\Requests\StoreEnqueteRequest;
use App\Http\Requests\UpdateEnqueteSectionRequest;
use App\Services\EnqueteService;
use App\Exports\EnqueteExport;
use App\Events\EnqueteCreated;
use App\Events\EnqueteSubmitted;
use App\Events\EnqueteValidated;
use App\Events\EnqueteRejected;
use App\Notifications\EnqueteValidatedNotification;
use App\Notifications\EnqueteRejectedNotification;
use App\Notifications\EnqueteSubmittedConfirmation;
use App\Notifications\EnqueteSubmittedAdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class EnqueteController extends Controller
{
    protected $enqueteService;

    public function __construct(EnqueteService $enqueteService)
    {
        $this->enqueteService = $enqueteService;
        $this->middleware('auth');

        $this->authorizeResource(Enquete::class, 'enquete', [
            'except' => ['edit', 'update']
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        // $enquetes = $this->enqueteService->getEnquetesForUser($user, $request->all());
        $query = $user->isAdmin() ? Enquete::with(['agent', 'etablissement']) : 
        Enquete::with('etablissement')->where('agent_id', $user->id);

        $query->latest();
        $enquetes = $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            $q->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhereHas('etablissement', function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%");
                })
                ->orWhereHas('agent', function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%");
                });
            });
        })->when($request->filled('statut'), function ($q) use ($request) {
            $q->where('statut', $request->statut);
        })->when($request->filled('date_debut'), function ($q) use ($request) {
            $q->whereDate('date_creation', '>=', $request->date_debut);
        })->when($request->filled('date_fin'), function ($q) use ($request) {
            $q->whereDate('date_creation', '<=', $request->date_fin);
        })->when($request->filled('etablissement'), function($q) use ($request) {
            $q->whereHas('etablissement', function($query) use ($request) {
                $query->where('nom', 'like', "%{$request->etablissement}%");
            });
        })->paginate($request->per_page ??20)
        ->withQueryString();

        $stats = $this->getDashboardStats($user);
        $etablissements = $user->isAdmin() ? Etablissement::orderBy('nom')->pluck('nom', 'id') : collect();
        $statuts = Enquete::getStatutLabels();
        return view('enquetes.index', compact('enquetes', 'stats', 'etablissements', 'statuts'));
    }

    public function create() {
        $user = Auth::user();
        $this->authorize('create', Enquete::class);
        $etablissements = $this->enqueteService->getAvailableEtablissementsForUser($user);
        if($etablissements->isEmpty()) {
            return redirect()->route('enquetes.index')
                ->with('warning', 'Aucun établissement disponible pour créer une nouvelle enquête.');
        }
        return view('enquetes.create', compact('etablissements'));
    }

    public function store(StoreEnqueteRequest $request) {
       try {
            $enquete = $this->enqueteService->createEnquete(Auth::id(),$request->validated());
            event(new EnqueteCreated($enquete));
            return redirect()->route('enquetes.edit', $enquete)
                ->with('success', 'Enquête créée avec succès. Vous pouvez maintenant les informations.');
       } catch (\Exception $e) {
           logger()->error('Erreur lors de la création de l\'enquête : ' , [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de l\'enquête. Veuillez réessayer.');
       }
    }

    public function show(Enquete $enquete) {
        $this->authorize('view', $enquete);
        $enquete->loadFullRelations();
        $statistics = $this->enqueteService->getStatistics($enquete);
        $historiqueFormate = $this->historyService->getFormattedHistory($enquete, 10);
        return view('enquetes.show', compact('enquete', 'statistics', 'historiqueFormate'));
    }

    public function edit(Enquete $enquete) {
        $this->authorize('update', Enquete::class);
        if ($enquete->isValidated()) {
            return redirect()->route('enquetes.show', $enquete)
                ->with('warning', 'Vous ne pouvez pas modifier une enquête validée ou rejetée.');
        }

        if(!$this->enqueteService->canBeModified($enquete)) {
            return redirect()->route('enquetes.show', $enquete)
                ->with('error', "Cette enquête ne peut pas être modifiée dans son état actuel."); 
        }

        $enquete->loadForEdit();

        $fournissseurs = Fournisseur::orderBy('nom')->get(['id', 'nom']);
        $completion = $this->enqueteService->getStatistics($enquete)['completion'];
        return view('enquetes.edit', compact('enquete', 'fournissseurs', 'completion'));
    }

    public function update(UpdateEnqueteSectionRequest $request, Enquete $enquete) {
        $this->authorize('update', $enquete);

        if ($enquete->isValidated()) {
            return back()
                ->with('error', 'Cette enquête a déjà été validée et ne peut plus être modifiée.');
        }

        try {
            $this->enqueteService->updateEnqueteSection($enquete, $request->validated('section'), $request);
            if ($result['success']) {
                $message = 'Modifications enregistrées avec succès.';

                if ($request->section === 'images') {
                    $message = ' '. $result['images_count'] . ' image(s) ajoutée(s).';
                }

                return back()->with('success', $message);
            } else {
                return back()
                    ->with('error', $result['message'] ?? 'Une erreur est survenue lors de la mise à jour de l\'enquête. Veuillez réessayer.');
            }
            
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la mise à jour de l\'enquête : ' , [
                'enquete_id' => $enquete->id,
                'section' => $request->section ?? 'non spécifiée',
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la mise à jour de l\'enquête. Veuillez réessayer.');
        }
    }


    public function submit(Enquete $enquete) {
        $this->authorize('submit', $enquete);

        if (!$enquete->isComplete()) {
            $missingSections = $this->enqueteService->getMissingSections($enquete);
            return back()
                ->with('error', 'L\'enquête n\'est pas complète. Sections manquantes: ') . implode(', ', $missingSections);
        }

        if (!$enquete->canBeSubmitted()) {
            return back()
                ->with('error', 'Seules les enquêtes au statut "brouillon" peuvent être soumises pour validation.');
        }

        try {
            $enquete->statut = 'en_cours';
            $this->enqueteService->recordSubmission($enquete, Auth::id());
            event(new EnqueteSubmitted($enquete));
            Auth::user()->notify(new EnqueteSubmittedConfirmation($enquete));
            return redirect()->route('enquetes.show', $enquete)
                ->with('success', 'Enquête soumise avec succès pour validation.');
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la soumission de l\'enquête : ' , [
                'enquete_id' => $enquete->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la soumission de l\'enquête. Veuillez réessayer.');
        }
    }  

    public function validate (Request $request, Enquete $enquete) {
        $this->authorize('validate', $enquete);

        if (!$enquete->canBeValidated()) {
            return back()
                ->with('error', 'Seules les enquêtes au statut "en_cours" peuvent être validées.');
        }

        try {
            $enquete->validate();
            $this->historyService->recordValidation($enquete->id, Auth::id());
            event(new EnqueteValidated($enquete, Auth::user(), $request->comment ?? null));
            return redirect()->route('enquetes.show', $enquete)
                ->with('success', 'Enquête validée avec succès.');
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la validation de l\'enquête : ' , [
                'enquete_id' => $enquete->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la validation de l\'enquête. Veuillez réessayer.');
        }
    }

    public function rejeter(Request $request, Enquete $enquete) {
        $this->authorize('reject', $enquete);
        $validated = $request->validate([
            'raison' => 'required|string|max:500'
        ]);
        if (!$enquete->canBeRejected()) {
            return back()
                ->with('error', 'Seules les enquêtes au statut "en_cours" ou "brouillon" peuvent être rejetées.');
        }
    }

    public function history(Enquete $enquete) {
        $this->authorize('viewHistory', $enquete);
        $historique = $enquete->historiqueModifications()->with('utilisateur')->orderBy('date_modification', 'desc')->paginate(20);
        $historiqueFormate = $this->historyService->getFormattedHistory($enquete);
        return view('enquetes.history', compact('enquete','historique','historiqueFormate'));
    }   

    public function exportExcel(Enquete $enquete) {
        $this->authorize('export', $enquete);
        $filename = "enquete-{$enquete->numero}-" . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new EnqueteExport($enquete), $filename);
    }

    public function exportPDF(Enquete $enquete) {
        $this->authorize('export', $enquete);
        $enquete->loadFullRelations();
        $pdf = PDF::loadView('enquetes.pdf.export', compact('enquete'))
            ->setPaper('a4', 'portrait')
            ->setOptions(['dpi' => 150, 'defaultFont' => 'Helvetica', 
            'isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true,
            'A4' =>'portrait']);
        $filename = "enquete-{$enquete->numero}-" . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function destroy(Enquete $enquete) {
        $this->authorize('delete', $enquete);

        if (!$enquete->canBeDeleted()) {
            return back()
                ->with('error', 'Seules les enquêtes au statut "brouillon" peuvent être supprimées.');
        }

        try {
            $this->enqueteService->deleteEnquete($enquete);
            $this->historyService->recordDeletion($enquete->id, Auth::id());
            return redirect()->route('enquetes.index')
                ->with('success', 'Enquête supprimée avec succès.');
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la suppression de l\'enquête : ' , [
                'enquete_id' => $enquete->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la suppression de l\'enquête. Veuillez réessayer.');
        }
    }

    public function restore($id) {
        $enquete = Enquete::withTrashed()->findOrFail($id);
        $this->authorize('restore', $enquete);

        try {
            $enquete->restore();
            $this->historyService->recordRestoration($enquete->id, Auth::id());
            return redirect()->route('enquetes.show', $enquete)
                ->with('success', 'Enquête restaurée avec succès.');
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la restauration de l\'enquête : ' , [
                'enquete_id' => $enquete->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la restauration de l\'enquête. Veuillez réessayer.');
        }
    }

    public function forceDestroy($id) {
        $enquete = Enquete::withTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $enquete);

        try {
            $this->enqueteService->forceDeleteEnquete($enquete);
            return redirect()->route('enquetes.index')
                ->with('success', 'Enquête supprimée définitivement avec succès.');
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la suppression définitive de l\'enquête : ' , [
                'enquete_id' => $enquete->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la suppression définitive de l\'enquête. Veuillez réessayer.');
        }
    }

    public function trash(Request $request) {
        $this->authorize('viewTrash', Enquete::class);
        $user = Auth::user();
        $query = $user->isAdmin() ? Enquete::onlyTrashed()->with(['agent', 'etablissement']) : 
        Enquete::onlyTrashed()->with('etablissement')->where('agent_id', $user->id);

        $enquetes = $query->latest()->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            $q->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhereHas('etablissement', function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%");
                })
                ->orWhereHas('agent', function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%");
                });
            });
        })->paginate(20);
        return view('enquetes.trash', compact('enquetes'));
    }

    public function stats(Request $request) {
        $user = Auth::user();
        $query = $user->isAdmin() ? Enquete::query() : Enquete::where('agent_id', $user->id);
        $stats = [
            'total' => $query->count(),
            'brouillon' => $query->where('statut', 'brouillon')->count(),
            'en_cours' => $query->where('statut', 'en_cours')->count(),
            'valide' => $query->where('statut', 'valide')->count(),
            'rejete' => $query->where('statut', 'rejete')->count(),
            'supprimees' => Enquete::onlyTrashed()->where(function($q) use ($user) {
                if (!$user->isAdmin()) {
                    $q->where('agent_id', $user->id);
                }
            })->count(),
            'completion_moyenne' => $this->enqueteService->calculateAverageCompletion($query)
        ];

        if($request->has('timeframe')) {
            $timeframe = $request->timeframe;
            $endDate = now(); 
            switch($timeframe) {
                case 'week':
                    $startDate = now()->subWeek();
                    break;

                case 'month':
                    $startDate = now()->subMonth();
                    break;

                case 'quarter':
                    $startDate = now()->subQuarter();
                    break;
                
                default:
                    $startDate = now()->subYear();
                    break;
            }

            $stats['evolution'] = $this->getStatsEvolution($query, $startDate, $endDate);
        }
        if ($request->wantsJson()) {
          return response()->json($stats);
        }
        return $stats;
    }
}