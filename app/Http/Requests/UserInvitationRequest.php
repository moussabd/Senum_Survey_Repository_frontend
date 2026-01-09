<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserInvitationRequest extends FormRequest {
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules() {
        return [
            'emails' => 'required|array|min:1',
            'emails.*' => 'email|distinct',
            'role' => 'required|in:admin,agent',
            'welcome_message' => 'nullable|string|max:500',
        ];
    }

     public function messages()
    {
        return [
            'emails.required' => 'Veuillez entrer au moins une adresse email.',
            'emails.*.email' => 'Une ou plusieurs adresses email sont invalides.',
            'emails.*.distinct' => 'Les adresses email doivent être uniques.',
        ];
    }
}