<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

class UserFormRequest extends FormRequest {
    public function authorize() {
        return auth()->user()->isAdmin();
    }

    public function rules() {
        $userId = $this->route('user')?->id;

        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'role' => 'required|in:admin,agent',
            'telephone' => 'nullable|string|max:20',
            'matricule' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'matricule')->ignore($userId),
            ],
            'date_embauche' => 'nullable|date',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string',
            'password' => $this->isMethod('POST') ? 'required|string|min:8|confirmed' : 'nullable|string|min:8|confirmed',
        ];
    }

    public function messages() {
        return [
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'matricule.unique' => 'Ce matricule est déjà attribué.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ];
    }
}
