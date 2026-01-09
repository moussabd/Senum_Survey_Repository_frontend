<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Seuls les administrateurs peuvent voir la liste des utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Un administrateur peut voir n'importe quel utilisateur
        if ($user->isAdmin()) {
            return true;
        }

        // Un agent peut seulement voir son propre profil
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Seuls les administrateurs peuvent créer des utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Un administrateur peut mettre à jour n'importe quel utilisateur
        // sauf lui-même (pour éviter les modifications accidentelles)
        if ($user->isAdmin()) {
            return $user->id !== $model->id;
        }

        // Un agent peut seulement mettre à jour son propre profil
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Un administrateur peut supprimer n'importe quel utilisateur
        // sauf lui-même (pour éviter l'autosuppression)
        if ($user->isAdmin()) {
            return $user->id !== $model->id;
        }

        // Les agents ne peuvent pas supprimer d'utilisateurs
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent restaurer des utilisateurs supprimés
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        // Personne ne peut supprimer définitivement des utilisateurs
        // On préfère l'archivage (soft delete)
        return false;
    }

    /**
     * Determine whether the user can invite new users.
     */
    public function invite(User $user): bool
    {
        // Seuls les administrateurs peuvent inviter de nouveaux utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the status of a user.
     */
    public function updateStatus(User $user, User $model): bool
    {
        // Un administrateur peut changer le statut de n'importe quel utilisateur
        // sauf le sien
        if ($user->isAdmin()) {
            return $user->id !== $model->id;
        }

        // Les agents ne peuvent pas changer de statut
        return false;
    }

    /**
     * Determine whether the user can reset the password of a user.
     */
    public function resetPassword(User $user, User $model): bool
    {
        // Un administrateur peut réinitialiser le mot de passe de n'importe quel utilisateur
        // sauf le sien (pour éviter les accidents)
        if ($user->isAdmin()) {
            return $user->id !== $model->id;
        }

        // Les agents ne peuvent réinitialiser que leur propre mot de passe
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can assign permissions.
     */
    public function assignPermissions(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent assigner des permissions
        // et seulement à d'autres utilisateurs (pas à eux-mêmes)
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can remove permissions.
     */
    public function removePermissions(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent retirer des permissions
        // et seulement à d'autres utilisateurs
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can view user statistics.
     */
    public function viewStatistics(User $user): bool
    {
        // Seuls les administrateurs peuvent voir les statistiques des utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can export users data.
     */
    public function export(User $user): bool
    {
        // Seuls les administrateurs peuvent exporter les données des utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can perform bulk actions on users.
     */
    public function bulkActions(User $user): bool
    {
        // Seuls les administrateurs peuvent effectuer des actions en masse
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update any user.
     * Méthode spéciale pour les actions administratives globales.
     */
    public function updateAny(User $user): bool
    {
        // Seuls les administrateurs peuvent modifier d'autres utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete any user.
     * Méthode spéciale pour les actions administratives globales.
     */
    public function deleteAny(User $user): bool
    {
        // Seuls les administrateurs peuvent supprimer d'autres utilisateurs
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view user activity logs.
     */
    public function viewActivityLogs(User $user, User $model): bool
    {
        // Un administrateur peut voir les journaux d'activité de n'importe qui
        if ($user->isAdmin()) {
            return true;
        }

        // Un agent peut seulement voir ses propres journaux
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can view user's enquêtes.
     */
    public function viewEnquetes(User $user, User $model): bool
    {
        // Un administrateur peut voir les enquêtes de n'importe qui
        if ($user->isAdmin()) {
            return true;
        }

        // Un agent peut seulement voir ses propres enquêtes
        // ou si c'est son profil qu'il consulte
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can manage user roles.
     */
    public function manageRole(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent gérer les rôles
        // et ne peuvent pas changer leur propre rôle
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can view user's profile.
     * Version simplifiée de view() pour les cas spécifiques.
     */
    public function viewProfile(User $user, User $model): bool
    {
        return $this->view($user, $model);
    }

    /**
     * Determine whether the user can edit user's profile.
     * Version simplifiée de update() pour les cas spécifiques.
     */
    public function editProfile(User $user, User $model): bool
    {
        return $this->update($user, $model);
    }

    /**
     * Determine whether the user can impersonate another user.
     * Fonctionnalité de débogage pour les administrateurs.
     */
    public function impersonate(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent s'impersonnifier en d'autres utilisateurs
        // et seulement pour le débogage (pas sur eux-mêmes)
        return $user->isAdmin() 
            && $user->id !== $model->id
            && config('app.debug'); // Seulement en mode développement
    }

    /**
     * Determine whether the user can reactivate a user account.
     */
    public function reactivate(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent réactiver des comptes
        // et ne peuvent pas réactiver leur propre compte
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can suspend a user account.
     */
    public function suspend(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent suspendre des comptes
        // et ne peuvent pas suspendre leur propre compte
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can view deleted users.
     */
    public function viewTrash(User $user): bool
    {
        // Seuls les administrateurs peuvent voir les utilisateurs supprimés
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view user's notifications.
     */
    public function viewNotifications(User $user, User $model): bool
    {
        // Un administrateur peut voir les notifications de n'importe qui
        if ($user->isAdmin()) {
            return true;
        }

        // Un agent peut seulement voir ses propres notifications
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can manage user's notification preferences.
     */
    public function manageNotificationPreferences(User $user, User $model): bool
    {
        // Chaque utilisateur peut gérer ses propres préférences de notification
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can verify user's email.
     */
    public function verifyEmail(User $user, User $model): bool
    {
        // Seuls les administrateurs peuvent vérifier les emails
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view user's permissions.
     */
    public function viewPermissions(User $user, User $model): bool
    {
        // Un administrateur peut voir les permissions de n'importe qui
        if ($user->isAdmin()) {
            return true;
        }

        // Un agent peut seulement voir ses propres permissions
        return $user->isAgent() && $user->id === $model->id;
    }

    /**
     * Determine whether the user can view user's security settings.
     */
    public function viewSecuritySettings(User $user, User $model): bool
    {
        // Chaque utilisateur peut voir ses propres paramètres de sécurité
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can update user's security settings.
     */
    public function updateSecuritySettings(User $user, User $model): bool
    {
        // Chaque utilisateur peut mettre à jour ses propres paramètres de sécurité
        return $user->id === $model->id;
    }
}