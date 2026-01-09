<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserInvitation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Events\UserRegisteredEvent;
use App\Events\UserStatusChangedEvent;
use App\Notifications\UserInvitedNotification;
use \App\Notifications\UserStatusChangedNotification;
use Illuminate\Support\Facades\Log;

class UserManagementService {
    public function createUser(array $data) {
        return DB::transaction(function () use ($data) {
            $password = $data['password'] ?? Str::random(12);

            $user = User::create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'mot_de_passe' => Hash::make($password),
                'role' => $data['role'],
                'telephone' => $data['telephone'] ?? null,
                'matricule' => $data['matricule'] ?? null,
                'date_embauche' => $data['date_embauche'] ?? null,
                'permissions' => $data['permissions'] ?? [],
            ]);

            event(new UserRegisteredEvent($user, true));

            return [
                'user' => $user,
                'password' => $password,
            ];
        });
    }

    public function inviteUsers(array $emails, string $role, string $welcomeMessage = null) {
        $invitations = [];

        foreach ($emails as $email) {
            $invitation = UserInvitation::create([
                'email' => $email,
                'role' => $role,
                'token' => Str::random(60),
                'expires_at' => now()->addDays(7),
            ]);

            // Générer un mot de passe temporaire
            $tempPassword = Str::random(12);
            
            // Envoyer l'invitation par email
            $invitation->notify(
                new UserInvitedNotification($invitation, $tempPassword, $welcomeMessage)
            );

            // Stocker le mot de passe temporaire (chiffré)
            $invitation->update(['temp_password' => Hash::make($tempPassword)]);
            
            $invitations[] = $invitation;
        }

        return $invitations;
    }

    public function updateUserStatus(User $user, string $status, User $changer) {
        $oldStatus = $user->status ?? 'active';

        $user->update(['status' => $status]);
        event(new UserStatusChangedEvent($user, $oldStatus, $status, $changer));

        $this->notifyUserStatusChange($user, $oldStatus, $status);

        return $user;
    }

    public function bulkUpdateUsers(array $userIds, array $data) {
        return DB::transaction(function () use ($userIds, $data) {
             $updatedUsers = [];
             foreach ($userIds as $userId) {
                $user = User::findOrFail($userId);
                
                // Vérifier les permissions
                if (isset($data['role']) && $user->isAdmin() && auth()->user()->id !== $user->id) {
                    // Empêcher la modification du rôle d'un autre admin
                    continue;
                }
                
                $user->update($data);
                $updatedUsers[] = $user;
             }

              return $updatedUsers;
        });
    }

    public function resetUserPassword(User $user, bool $sendEmail = true)
    {
        $newPassword = Str::random(12);

        $user->update([
            'mot_de_passe' => Hash::make($newPassword),
            'password_changed_at' => null,
        ]);

        if ($sendEmail) {
            $user->notify(new \App\Notifications\PasswordResetNotification($newPassword));
        }

        return $newPassword;
    }

    public function assignPermissions(User $user, array $permissions) {
        $currentPermissions = $user->permissions ?? [];
        $updatedPermissions = array_unique(array_merge($currentPermissions, $permissions));

        $user->update(['permissions' => $updatedPermissions]);

        Log::info('Permissions assigned to user', [
            'user_id' => $user->id,
            'permissions' => $permissions,
        ]);
        
        return $user;
    }

    public function removePermissions(User $user, array $permissions) {
        $currentPermissions = $user->permissions ?? [];
        $updatedPermissions = array_diff($currentPermissions, $permissions);

        $user->update(['permissions' => array_values($updatedPermissions)]);

        Log::info('Permissions removed from user', [
            'user_id' => $user->id,
            'permissions' => $permissions,
        ]);

        return $user;
    }

    private function notifyUserStatusChange(User $user, $oldStatus, $newStatus) {
        $statusLabels = [
            'active' => 'actif',
            'inactive' => 'inactif',
            'suspended' => 'suspendu',
            'pending' => 'en attente',
        ];

        $notification = new UserStatusChangedNotification(
            $user,
            $statusLabels[$oldStatus] ?? $oldStatus,
            $statusLabels[$newStatus] ?? $newStatus
        );

        $user->notify($notification);
    }

     public function getUserStatistics()
    {
        return [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
            'pending' => User::where('status', 'pending')->count(),
            'admins' => User::admins()->count(),
            'agents' => User::agents()->count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
            'users_by_role' => User::groupBy('role')->select('role', DB::raw('count(*) as count'))->get(),
        ];
    }


}