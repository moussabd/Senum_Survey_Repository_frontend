<?php

namespace App\Http\Controllers;

use App\Models\Enquete;
use App\Models\Etablissement;
use App\Models\Fournisseur;
use App\Http\Requests\StoreEnqueteRequest;
use App\Http\Requests\UpdateEnqueteSectionRequest;
use App\Services\EnqueteService;
use App\Services\HistoryService;
use App\Services\StorageService;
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
    protected $historyService;

    public function __construct(EnqueteService $enqueteService, HistoryService $historyService)
    {
        $this->enqueteService = $enqueteService;
        $this->historyService = $historyService;
        $this->middleware('auth');

        $this->authorizeResource(Enquete::class, 'enquete', [
            'except' => ['edit', 'update', 'submit', 'validateEnquete', 'rejeter', 'history'
            , 'exportExcel', 'exportPDF', 'trash', 'restore', 'forceDestroy', 'stats']
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        // $enquetes = $this->enqueteService->getEnquetesForUser($user, $request->all());
        $query = $user->isAdmin() ? Enquete::with(['agent', 'etablissement'])->distinct() : 
        Enquete::with('etablissement')->where('agent_id', $user->id)->distinct();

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
        $chartData = $this->getChartData($user);
        $etablissements = $user->isAdmin() ? Etablissement::orderBy('nom')->get()->unique('nom')->pluck('nom', 'id') : collect();
        $statuts = Enquete::getStatutLabels();
        return view('enquetes.index', compact('enquetes', 'stats', 'chartData', 'etablissements', 'statuts'));
    }

    public function create() {
        $user = Auth::user();
        $this->authorize('create', Enquete::class);
        $etablissements = $this->enqueteService->getAvailableEtablissementsForUser($user);
        if($etablissements->isEmpty()) {
            return redirect()->route('enquetes.index')
                ->with('warning', 'Aucun établissement disponible pour créer une nouvelle enquête.');
        }
         $agent = Auth::user();
        return view('enquetes.create', compact('etablissements', 'agent'));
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
        $this->authorize('update', $enquete);
        if ($enquete->isValidated() || $enquete->isRejected()) {
            return redirect()->route('enquetes.show', $enquete)
                ->with('warning', 'Vous ne pouvez pas modifier une enquête validée ou rejetée.');
        }

        if(!$this->enqueteService->canBeModified($enquete)) {
            return redirect()->route('enquetes.show', $enquete)
                ->with('error', "Cette enquête ne peut pas être modifiée dans son état actuel."); 
        }

        $enquete->loadForEdit();
        $fournissseurs = Fournisseur::orderBy('nom')->get(['id', 'nom']);
        $statistics = $this->enqueteService->getStatistics($enquete);
        echo $statistics['completion'];
        return view('enquetes.edit', compact('enquete', 'fournissseurs', 'statistics'));
    }

    public function update(UpdateEnqueteSectionRequest $request, Enquete $enquete) {
        $this->authorize('update', $enquete);

        if ($enquete->isValidated()) {
            return back()
                ->with('error', 'Cette enquête a déjà été validée et ne peut plus être modifiée.');
        }

         if ($user->isAgent()) {
        // L'agent ne peut modifier que ses propres enquêtes
        if ($user->id !== $enquete->agent_id) {
            abort(403, 'Vous ne pouvez pas modifier cette enquête.');
        }
        
        // L'agent ne peut modifier que les enquêtes en brouillon ou rejetées
        if (!$enquete->canBeSubmitted()) {
            return back()
                ->with('error', 'Vous ne pouvez pas modifier une enquête ' . 
                       ($enquete->statut === 'en_cours' ? 'en cours de validation' : 'validée') . '.');
        }

      
    }

       if ($user->isAdmin()) {
        abort(403, 'Les administrateurs ne peuvent pas modifier le contenu des enquêtes.');
    }
        try {
            $result = $this->enqueteService->updateSection($enquete, $request->validated('section'), $request);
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

    public function deleteImage(Image $image, StorageService $storageService) {
        $enquete = $image->enquete;
        $this->authorize('update', $enquete);

        if ($enquete->isValidated()) {
            return back()
                ->with('error', 'Cette enquête a déjà été validée ou rejetée et ne peut plus être modifiée.');
        }

        try {
            $storageService->deleteFile($image->nom_fichier);
            if ($image->thumbnail_path) {
                $storageService->deleteFile($image->thumbnail_path);
            }
            $image->delete();
            // $this->historyService->recordImageDeletion($enquete->id, Auth::id(), $image->id);
            return back()->with('success', 'Image supprimée avec succès.');
        } catch (\Exception $e) {
            logger()->error('Erreur lors de la suppression de l\'image : ' , [
                'image_id' => $image->id,
                'enquete_id' => $enquete->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
           ]);
           return back()->with('error', 'Une erreur est survenue lors de la suppression de l\'image. Veuillez réessayer.');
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

    public function validateEnquete(Request $request, Enquete $enquete) {
        $this->authorize('validate', $enquete);

        if (!$enquete->canBeValidated()) {
            return back()
                ->with('error', 'Seules les enquêtes au statut "en_cours" peuvent être validées.');
        }

        try {
            $enquete->validate();
            $this->historyService->recordValidation($enquete->id, Auth::id());
            event(new EnqueteValidated($enquete, Auth::user(), $request->comment ?? null));

            if($enquete->agent) {
                $enquete->agent->notify(new EnqueteValidatedNotification($enquete, Auth::user(), $request->comment ?? null));
            }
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

        if (!Auth::user()->isAdmin()) {
                abort(403, 'Seuls les administrateurs peuvent rejeter les enquêtes.');
        }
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

   public function getDashboardStats($user)
{
    $baseQuery = $user->isAdmin()
        ? Enquete::query()
        : Enquete::where('agent_id', $user->id);

    return [
        'total' => (clone $baseQuery)->count(),

        'brouillon' => (clone $baseQuery)
            ->where('statut', 'brouillon')
            ->count(),

        'en_cours' => (clone $baseQuery)
            ->where('statut', 'en_cours')
            ->count(),

        'valide' => (clone $baseQuery)
            ->where('statut', 'valide')
            ->count(),

        'rejete' => (clone $baseQuery)
            ->where('statut', 'rejete')
            ->count(),

        'supprimees' => Enquete::onlyTrashed()
            ->when(!$user->isAdmin(), function ($q) use ($user) {
                $q->where('agent_id', $user->id);
            })
            ->count(),

        'completion_moyenne' => $this->calculateAverageCompletion(
            clone $baseQuery
        ),
    ];
}


   private function getChartData($user)
{
    $query = $user->isAdmin()
        ? Enquete::query()
        : Enquete::where('agent_id', $user->id);

    // 1️⃣ Statuts
    $rawStatus = [
        'brouillon' => (clone $query)->where('statut', 'brouillon')->count(),
        'en_cours'  => (clone $query)->where('statut', 'en_cours')->count(),
        'valide'    => (clone $query)->where('statut', 'valide')->count(),
        'rejete'    => (clone $query)->where('statut', 'rejete')->count(),
    ];

    // 2️⃣ Mensuel (6 derniers mois)
    $monthlyRaw = (clone $query)
        ->where('date_creation', '>=', now()->subMonths(5)->startOfMonth())
        ->selectRaw('COUNT(*) as total, MONTH(date_creation) as month, YEAR(date_creation) as year')
        ->groupBy('year', 'month')
        ->orderBy('year')
        ->orderBy('month')
        ->get();

    $monthlyData = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = now()->subMonths($i);
        $label = $date->locale('fr')->monthName . ' ' . $date->year;
        $monthlyData[$label] = 0;
    }

    foreach ($monthlyRaw as $row) {
        $date = now()->setDate($row->year, $row->month, 1);
        $label = $date->locale('fr')->monthName . ' ' . $row->year;
        $monthlyData[$label] = $row->total;
    }

    // 3️⃣ Par agent (admin)
    $agentData = [];

    if ($user->isAdmin()) {
        $agentData = Enquete::selectRaw('agent_id, COUNT(*) as total')
            ->groupBy('agent_id')
            ->with('agent')
            ->get()
            ->filter(fn ($row) => $row->agent)
            ->mapWithKeys(fn ($row) => [
                $row->agent->nom . ' ' . $row->agent->prenom => $row->total
            ])
            ->toArray();
    }

    return [
        'status' => [
            'labels' => ['Validées', 'En cours', 'Brouillons', 'Rejetées'],
            'data'   => [
                $rawStatus['valide'],
                $rawStatus['en_cours'],
                $rawStatus['brouillon'],
                $rawStatus['rejete'],
            ],
        ],
        'monthly' => [
            'labels' => array_keys($monthlyData),
            'data'   => array_values($monthlyData),
        ],
        'agents' => [
            'labels' => array_keys($agentData),
            'data'   => array_values($agentData),
        ],
    ];
}


    private function calculateAverageCompletion($query) {
        $enquetes = $query->get();
        if ($enquetes->isEmpty()) {
            return 0;
        }
        $totalCompletion = 0;
        $count = 0;

        foreach ($enquetes as $enquete) {
            $stats = $this->enqueteService->getStatistics($enquete);
            $totalCompletion += $stats['completion'];
            $count++;
        }

        return  $count > 0? round($totalCompletion / $count) :   0;
    }
}