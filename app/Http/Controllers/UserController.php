<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInvitation;
use App\Http\Requests\UserFormRequest;
use App\Http\Requests\UserInvitationRequest;
use App\Services\UserManagementService;
use App\Exports\UsersStatisticsExport;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserManagementService $userService)
    {
        $this->middleware('auth');
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
         $this->authorize('viewAny', User::class);

         $query = User::query()->with(['enquetes']);
         $search = $request->input('search');
         if($search) {
            $query->where(function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('prenom', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('matricule', 'LIKE', "%{$search}%");
            });
        }

        $status = $request->input('status');

        if($status) {
            $query->where('status', $status);
        }

        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $query->orderBy($sort, $direction);
        
        // Pagination avec cache
        $cacheKey = 'users_page_' . md5(serialize($request->all()));
        $users = Cache::remember($cacheKey, 300, function() use ($query) {
            return $query->paginate(20);
        });

        $stats = $this->userService->getUserStatistics();
        
        // Invitations en attente
        $pendingInvitations = UserInvitation::where('expires_at', '>', now())
            ->whereNull('accepted_at')
            ->count();
            
        return view('admin.users.index', compact('users', 'stats', 'pendingInvitations'));

    }

    public function create() {
        $this->authorize('create', User::class);

        $defaultPermissions = config('permissions.default', []);
        $availablePermissions = config('permissions.available', []);
        
        return view('admin.users.create', compact('defaultPermissions', 'availablePermissions'));
    }

    public function store(UserFormRequest $request) {
        try {
            $result = $this->userService->createUser($request->validated());
            
            return redirect()->route('users.index')
                ->with('success', 'Utilisateur créé avec succès. Mot de passe temporaire: ' . $result['password']);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(User $user) {

        $this->authorize('view', $user);
        $user->loadCount('historiqueModifications');
        echo $user->permissions;
        $enqueteStats = null;

        if ($user->isAgent()) {
              $user->loadCount('enquetes');
            $user->load(['enquetes' => function($query) {
                $query->latest()->limit(10);
            }]);
            
            $enqueteStats = $user->statistiquesEnquetes();
        }

        $activityLog = $user->historiqueModifications()
            ->with('enquete')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.users.show', compact('user', 'enqueteStats', 'activityLog'));
    }

    public function edit(User $user) {
         $this->authorize('update', User::class);

        $availablePermissions = config('permissions.available', []);
        
        return view('admin.users.edit', compact('user', 'availablePermissions'));
    }

    public function update(UserFormRequest $request, User $user) {
        try {
            $data = $request->validated();
            
            // Ne pas mettre à jour le mot de passe si vide
            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                $data['mot_de_passe'] = bcrypt($data['password']);
                unset($data['password']);
            }

            $user->update($data);
            
            // Invalider le cache
            Cache::tags(['users'])->flush();
            
            return redirect()->route('users.show', $user)
                ->with('success', 'Utilisateur mis à jour avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(User $user) {
         $this->authorize('delete', User::class);

         
    if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }

    try {
        DB::transaction(function() use ($user) {
                // Archiver l'utilisateur au lieu de le supprimer
                $user->update([
                    'deleted_at' => now(),
                    'status' => 'deleted',
                    'email' => $user->email . '_deleted_' . time(),
                ]);
            });

         return redirect()->route('users.index')
                ->with('success', 'Utilisateur archivé avec succès');
    } catch (\Exception $e) {
         return back()->with('error', 'Erreur lors de l\'archivage: ' . $e->getMessage());
    }

    }

    public function invite(UserInvitationRequest $request)
    {
        try {
            $invitations = $this->userService->inviteUsers(
                $request->emails,
                $request->role,
                $request->welcome_message
            );
            
            return response()->json([
                'success' => true,
                'message' => count($invitations) . ' invitation(s) envoyée(s)',
                'invitations' => $invitations,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi des invitations: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function acceptInvitation(Request $request, UserInvitation $invitation)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'Lien d\'invitation invalide ou expiré');
        }
        
        // Vérifier si l'invitation est toujours valide
        if ($invitation->expires_at < now() || $invitation->accepted_at) {
            abort(403, 'Cette invitation n\'est plus valide');
        }
        
        return view('auth.invitation-accept', compact('invitation'));
    }

    public function completeInvitation(Request $request, UserInvitation $invitation) {
          $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
        ]);

        try {
             DB::transaction(function() use ($request, $invitation) {
                // Créer l'utilisateur
                $user = User::create([
                    'nom' => $request->nom,
                    'prenom' => $request->prenom,
                    'email' => $invitation->email,
                    'mot_de_passe' => bcrypt($request->password),
                    'role' => $invitation->role,
                    'telephone' => $request->telephone,
                    'status' => 'active',
                ]);

                $invitation->update([
                    'accepted_at' => now(),
                    'user_id' => $user->id,
                ]);

                $user->notify(new \App\Notifications\UserAccountActivatedNotification($user));
             });
            
            return redirect()->route('login')
                ->with('success', 'Compte activé avec succès. Vous pouvez maintenant vous connecter.'); 
            //code...
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'activation du compte: ' . $e->getMessage());
            //throw $th;
        }
    }

    public function updateStatus(Request $request, User $user) {
            $this->authorize('update', User::class);

            $request->validate([
                'status' => 'required|in:active,inactive,suspended',
                'reason' => 'nullable|string|max:500',
            ]);

            try {
                 $this->userService->updateUserStatus(
                    $user,
                    $request->status,
                    auth()->user()
                 );
                 if($request->reason) {
                    HistoriqueActivite::create([
                        'utilisateur_id' => auth()->id(),
                        'action' => 'changement_statut_utilisateur',
                        'description' => 'Changement de statut: ' . $request->reason,
                        'donnees' => [
                            'user_id' => $user->id,
                            'new_status' => $request->status,
                            'reason' => $request->reason,
                        ],
                    ]);
                 }
                return response()->json([
                    'success' => true,
                    'message' => 'Statut mis à jour avec succès',
                    'user' => $user->fresh(),
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage(),
                ], 500);
            }

    }

    public function resetPassword(User $user) {
        $this->authorize('update', User::class);
        try {
            $newPassword = $this->userService->resetUserPassword($user, true);
            
            return response()->json([
                'success' => true,
                'message' => 'Mot de passe réinitialisé avec succès',
                'password' => $newPassword, // Retourné uniquement pour l'admin
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage(),
            ], 500);
        }

    }

    public function bulkActions(Request $request) {
        $this->authorize('updateAny', User::class);

        $request->validate([
            'action' => 'required|in:activate,deactivate,suspend,delete,assign_role',
            'users' => 'required|array',
            'users.*' => 'exists:users,id',
            'role' => 'required_if:action,assign_role|in:admin,agent',
        ]);

        try {
            $count = 0;

            switch($request) {
                case 'activate':
                    $this->userService->bulkUpdateUsers($request->users, ['status' => 'active']);
                    $count = count($request->users);
                    break;
                    
                case 'deactivate':
                    $this->userService->bulkUpdateUsers($request->users, ['status' => 'inactive']);
                    $count = count($request->users);
                    break;

                case 'assign_role':
                    $this->userService->bulkUpdateUsers($request->users, ['role' => $request->role]);
                    $count = count($request->users);
                    break;
                    
                case 'delete':
                    $count = User::whereIn('id', $request->users)
                        ->where('id', '!=', auth()->id())
                        ->delete();
                    break;
            }

            Cache::tags(['users'])->flush();
            
            return response()->json([
                'success' => true,
                'message' => "Action réalisée sur {$count} utilisateur(s)",
                'count' => $count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function assignPermissions(Request $request, User $user)
    {
        $this->authorize('update', $user);
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'string|in:' . implode(',', config('permissions.available', [])),
        ]);

        try {
            $this->userService->assignPermissions($user, $request->permissions);
            
            return response()->json([
                'success' => true,
                'message' => 'Permissions attribuées avec succès',
                'permissions' => $user->permissions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage(),
            ], 500);
        }
    } 

    public function removePermissions(Request $request, User $user)
    {
        $this->authorize('update', $user);
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'string|in:' . implode(',', config('permissions.available', [])),
        ]);

        try {
            $this->userService->removePermissions($user, $request->permissions);
            
            return response()->json([
                'success' => true,
                'message' => 'Permissions retirées avec succès',
                'permissions' => $user->permissions,
            ]);
        } catch (\Exception $e) {
             return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function export(Request $request)
    {
        $this->authorize('exportAny', User::class);
        
        $users = User::with(['enquetes'])
            ->when($request->has('role'), function($q) use ($request) {
                $q->where('role', $request->role);
            })
            ->when($request->has('status'), function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->has('date_from'), function($q) use ($request) {
            $q->where('created_at', '>=', $request->date_from);
            })
            ->when($request->has('date_to'), function($q) use ($request) {
                $q->where('created_at', '<=', $request->date_to);
            })
            ->get();

            $filters = $request->only(['role', 'status', 'date_from', 'date_to']);
        
        return (new UsersExport($users, $filters))
            ->download('utilisateurs-senum-' . date('Y-m-d') . '.xlsx');
    }

    public function exportStats(Request $request) {
        $this->authorize('viewStatistics', User::class);
            
            $stats = [
                'total_users' => User::count(),
                'active_users' => User::where('status', 'active')->count(),
                'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
                'admins_count' => User::admins()->count(),
                'agents_count' => User::agents()->count(),
            ];
            
            return (new UsersStatisticsExport($stats))
                ->download('statistiques-utilisateurs-' . date('Y-m-d') . '.xlsx');
    }


}