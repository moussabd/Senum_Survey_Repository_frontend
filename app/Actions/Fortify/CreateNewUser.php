<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'role' => ['required', Rule::in(['admin', 'agent'])],
            'telephone' => ['required', 'string', 'max:20'],
            'matricule' => ['required_if:role,agent', 'string', 'max:50', 'unique:users'],
            'date_embauche' => ['required_if:role,agent', 'date'],
            'permissions' => ['sometimes', 'array'],
        ], [
            'matricule.required_if' => 'Le matricule est requis pour les agents.',
            'date_embauche.required_if' => 'La date d\'embauche est requise pour les agents.',
        ])->validate();

        $userData = [
            'nom' => $input['nom'],
            'prenom' => $input['prenom'],
            'email' => $input['email'],
            'mot_de_passe' => Hash::make($input['password']),
            'role' => $input['role'],
            'telephone' => $input['telephone'],
        ];

        if ($input['role'] === 'agent') {
            $userData['matricule'] = $input['matricule'];
            $userData['date_embauche'] = $input['date_embauche'];
            $userData['permissions'] = null;
        } else {
            $userData['matricule'] = null;
            $userData['date_embauche'] = null;
            $userData['permissions'] = $input['permissions'] ?? ['read', 'write', 'delete', 'manage_users'];
        }

        return User::create($userData);
    }
}