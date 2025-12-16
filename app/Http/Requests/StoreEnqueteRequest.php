<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

class StoreEnqueteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->isAgent();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'etablissement_id' => [
                'required',
                'exists:etablissements,id',
                Rule::unique('enquetes')->where(function ($query) {
                    return $query->where('etablissement_id', $this->etablissement_id)
                    ->whereNotIn('statut', ['valide', 'rejete']);
                })->ignore($this->route('enquete'))
            ],
            'date_creation' => [
                'required',
                'date',
                'before_or_equal:today'
            ],
            'raison_duplication' => 'nullable|string|max:500'
        ];
    }

    public function messages() {
        return [
            'etablissement_id.required' => 'Veuillez sélectionner un établissement.',
            'etablissement_id.exists' => 'L\établissement sélectionné n\'existe pas.',
            'etablissement_id.unique' => 'Une enquête active existe déjà pour cet établissement.',
            'date_creation.required' => 'La date de création est obligatoire.',
            'date_creation.date' => 'La date de création doit être une date valide.',
            'date_creation.before_or_equal' => 'La date de création ne peut pas être dans le futur.'
        ];
    }

    public function withValidator($validator) {
        $validator->after(function ($validator) {
            $user = auth()->user();
            $establishment = Etablissement::find($this->etablissement_id);

            if ($establishment && !$user->canAccessEstablishment($establishment)) {
                $validator->errors()->add(
                    'etablissement_id',
                    'Vous n\'avez pas accès à cet établissement.'
                );
            }
        });
    }
}
