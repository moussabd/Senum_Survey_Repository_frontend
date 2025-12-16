<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnqueteSectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $enquete = $this->route('enquete');
        return auth()->user()->can('update', $enquete);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $section = $this->input('section');
        $rules = [
            'section' => [
                'required',
                'string',
                Rule::in([
                    'informations_generales',
                    'connectivite',
                    'caracteristiques_batiment',
                    'wifi',
                    'cablage',
                    'equipements_wan',
                    'environnement_energie',
                    'objectifs_connectivite',
                    'images',
                    'fournisseurs',
                    'inventaire_actifs',
                    'inventaire_passifs',
                    'inventaire_energie'
                ])
            ]
                ];
        
        switch($section) {
            case 'informations_generales': 
                $rules['nom_directeur'] = 'required|string|max:255';
                $rules['telephone_directeur'] = 'required|string|max:20';
                $rules['email_directeur'] = 'nullable|email|max:255';
                $rules['interlocuteur_est_directeur'] = 'boolean';
                break;

            case 'connectivite':
                $rules['responsable_site'] = 'required|string|max:255';
                $rules['correspondant_technique']= 'required|string|max:255';
                $rules['connexion_internet'] = 'required|string|max:100';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'caracteristiques_batiment':
                $rules['nb_etages'] = 'required|integer|min:1';
                $rules['nb_pieces_par_etage'] = 'required|integer|min:1';
                $rules['type_structure'] = 'required|string|max:100';
                $rules['faux_plafonds'] = 'boolean';
                $rules['surface_totale'] = 'required|numeric|min:0';
                $rules['gaines_techniques'] = 'boolean';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'wifi':
                $rules['nb_points_acces'] = 'required|integer|min:0';
                $rules['marque_AP'] = 'required|string|max:100';
                $rules['position_AP'] = 'required|string|max:100';
                $rules['nb_SSID'] = 'required|integer|min:0';
                $rules['noms_SSID'] = 'nullable|string';
                $rules['SSID_visibles'] = 'boolean';
                $rules['type_securite'] = 'required|string|max:100';
                $rules['tests_signal'] = 'boolean';
                $rules['outil_test'] = 'nullable|string|max:100';
                $rules['zones_faible_couverture'] = 'nullable|string';
                $rules['controleur_existant'] = 'boolean';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'cablage':
                $rules['type_cable'] = 'required|string|max:100';
                $rules['etat_cablage'] = 'required|string|max:100';
                $rules['date_installation'] = 'nullable|date';
                $rules['type_cable_requis'] = 'required|string|max:100';
                $rules['nb_cables_requis'] = 'required|integer|min:0';
                $rules['schema_disponible'] = 'boolean';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'equipements_wan':
                $rules['baies_presentes'] = 'boolean';
                $rules['quantite_baies'] = 'nullable|integer|min:0';
                $rules['nb_unites'] = 'nullable|integer|min:0';
                $rules['emplacement_baies'] = 'nullable|string|max:255';
                $rules['securite_baies'] = 'boolean';
                $rules['equipements_PoE'] = 'boolean';
                $rules['internet_disponible'] = 'boolean';
                $rules['etat_connexion'] = 'nullable|string|max:100';
                $rules['debit_upload'] = 'nullable|numeric|min:0';
                $rules['debit_download'] = 'nullable|numeric|min:0';
                $rules['type_liaison'] = 'nullable|string|max:100';
                $rules['equipement_edge'] = 'nullable|string|max:100';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'environnement_energie':
                $rules['circuit_secteur'] = 'boolean';
                $rules['circuit_ondule'] = 'boolean';
                $rules['onduleur_central_fonctionnel'] = 'boolean';
                $rules['onduleur_monoposte_fonctionnel'] = 'boolean';
                $rules['securite_electronique'] = 'boolean';
                $rules['panneaux_solaires'] = 'boolean';
                $rules['nb_prises_electriques'] = 'nullable|integer|min:0';
                $rules['securite_physique'] = 'boolean';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'objectifs_connectivite':
                $rules['nb_prises_RJ45'] = 'required|integer|min:0';
                $rules['nb_points_acces_requis'] = 'required|integer|min:0';
                $rules['controleur_central'] = 'boolean';
                $rules['pop_plus_proche'] = 'required|string|max:100';
                $rules['observations'] = 'nullable|string|max:500';
                break;

            case 'images':
                $rules['images.*'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120';
                $rules['categorie'] = 'required|string|max:100';
                $rules['description'] = 'nullable|string|max:255';
                $rules['supprimer_images'] = 'nullable|array';
                $rules['supprimer_images.*'] = 'exists:images,id';
                break;

            case 'fournisseurs':
                $rules['fournisseurs'] = 'nullable|array';
                $rules['fournisseurs.*'] = 'exists:fournisseurs,id';
                $rules['services.*.type'] = 'nullable|string|max:100';
                $rules['services.*.contrat'] = 'nullable|string|max:100';
                $rules['services.*.date_expiration'] = 'nullable|date';
                break;

            case 'inventaire_actifs':
                $rules['equipements'] = 'nullable|array';
                $rules['equipements.*.nom'] = 'required|string|max:255';
                $rules['equipements.*.localisation'] = 'required|string|max:255';
                $rules['equipements.*.type'] = 'required|string|max:100';
                $rules['equipements.*.marque'] = 'required|string|max:100';
                $rules['equipements.*.modele'] = 'required|string|max:100';
                $rules['equipements.*.obsolescence'] = 'nullable|string|max:100';
                $rules['equipements.*.PoE'] = 'boolean';
                break;

            case 'inventaire_passifs':
                $rules['equipements'] = 'nullable|array';
                $rules['equipements.*.type_equipement'] = 'required|string|max:100';
                $rules['equipements.*.localisation'] = 'required|string|max:255';
                $rules['equipements.*.nb_unites'] = 'required|integer|min:1';
                $rules['equipements.*.type_panneau'] = 'nullable|string|max:100';
                break;

            case 'inventaire_energie':
                $rules['equipements'] = 'nullable|array';
                $rules['equipements.*.nom'] = 'required|string|max:255';
                $rules['equipements.*.localisation'] = 'required|string|max:255';
                $rules['equipements.*.source_secteur'] = 'boolean';
                $rules['equipements.*.onduleur'] = 'boolean';
                $rules['equipements.*.groupe_electrogene'] = 'boolean';
                break;
        }

        return $rules;
    }

    public function attributes() {
        return [
            'etablissement_id' => 'établissement',
            'date_creation' => 'date de création',
            'nom_directeur' => 'nom du directeur',
            'telephone_directeur' => 'téléphone du directeur',
            'email_directeur' => 'email du directeur',
            'nb_prises_RJ45' => 'nombre de prises RJ45',
            'nb_points_acces_requis' => 'nombre de points d\'accès requis',
            'pop_plus_proche' => 'POP le plus proche',
            'images.*' => 'image',
            'nb_points_acces' => 'nombre de points d\'accès',
            'marque_AP' => 'marque des points d\accès',
            'position_AP' => 'position des points d\accès',
            'nb_SSID' => 'nombre de SSID',
            'SSID_visibles' => 'SSID visibles',
            'type_securite' => 'type de sécurité',
            'tests_signal' => 'tests de signal',
            'zones_faible_couverture' => 'zones de faible couverture',
            'controleur_existant' => 'contrôleur existant',
            'type_cable' => 'type de câble',
            'etat_cablage' => 'état du câblage',
            'type_cable_requis' => 'type de câble requis',
            'nb_cables_requis' => 'nombre de câbles requis',
            'schema_disponible' => 'schéma disponible',
            'baies_presentes' => 'baies présentes',
            'equipements_PoE' => 'équipements PoE',
            'internet_disponible' => 'internet disponible',
            'debit_upload' => 'débit upload',
            'debit_download' => 'débit download',
            'type_liaison' => 'type de liaison',
            'circuit_secteur' => 'circuit secteur',
            'circuit_ondule' => 'circuit ondulé',
            'onduleur_central_fonctionnel' => 'onduleur central fonctionnel',
            'onduleur_monoposte_fonctionnel' => 'onduleur monoposte fonctionnel',
            'securite_electronique' => 'sécurité électronique',
            'panneaux_solaires' => 'panneaux solaires',
            'securite_physique' => 'sécurité physique',
            'controleur_central' => 'contrôleur central',
            'PoE' => 'PoE',
            'obsolescence' => 'obsolescence',
        ];
    }

    public function messages() {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Le champ :attribute doit être une adresse email valide.',
            'integer' => 'Le champ :attribute doit être un nombre entier.',
            'numeric' => 'Le champ :attribute doit être un nombre.',
            'boolean' => 'Le champ :attribute doit être vrai ou faux',
            'date'  => 'Le champ :attrivute doit être une date valide.',
            'image'  => 'Le fichier :attribute doit être une image.',
            'mimes'  => 'Le fichier :attribute doit être de type :values.',
            'max'  => [
                'string'  => 'Le champ :attribute ne doit pas dépasser :max caractères.',
                'file'  => 'Le fichier :attribute ne doit pas dépasser :max kilo-octets.'
            ],
            'fournisseurs.*.exists' => 'Le fournisseur sélectionné n\'existe pas.',
            'supprimer_images.*.exists' => 'L\'image sélectionnée n\'existe pas.',
        ];
    }

    public function prepareForValidation() {
        if($this->has('noms_SSID') && is_string($this->noms_SSID)) {
            $this->merge(['noms_SSID' => json_decode($this->noms_SSID, true) ?? []]);
        }

        if($this->has('zones_faible_couverture') && is_string($this->zones_faible_couverture)) {
            $this->merge(['zones_faible_couverture' => json_decode($this->zones_faible_couverture, true) ?? []]);
        }

        $booleanFields = [
            'interlocuteur_est_directeur',
            'faux_plafonds',
            'gaines_techniques',
            'SSID_visibles',
            'tests_signal',
            'controleur_existant',
            'schema_disponible',
            'baies_presentes',
            'securite_baies',
            'equipements_POE',
            'internet_disponible',
            'circuit_secteur',
            'circuit_ondule',
            'onduleur_central_fonctionnel',
            'onduleur_monoposte_fonctionnel',
            'securite_electronique',
            'panneaux_solaires',
            'securite_physique',
            'controleur_central'
        ];

        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $this->merge([
                    $field => filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN)
                ]);
            }
        }

         $inventaireSections = ['inventaire_actifs', 'inventaire_passifs', 'inventaire_energie'];
        if (in_array($this->input('section'), $inventaireSections) && $this->has('equipements')) {
            if (is_string($this->equipements)) {
                $this->merge(['equipements' => json_decode($this->equipements, true) ?? []]);
            }
        }

        // Pour les fournisseurs avec services
        if ($this->input('section') === 'fournisseurs' && $this->has('services')) {
            if (is_string($this->services)) {
                $this->merge(['services' => json_decode($this->services, true) ?? []]);
            }
        }
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $section = $this->input('section');
            
            // Validation conditionnelle supplémentaire
            switch ($section) {
                case 'cablage':
                    if ($this->filled('date_installation')) {
                        $date = \Carbon\Carbon::parse($this->date_installation);
                        if ($date->isFuture()) {
                            $validator->errors()->add(
                                'date_installation',
                                'La date d\'installation ne peut pas être dans le futur.'
                            );
                        }
                    }
                    break;
                    
                case 'wifi':
                    if ($this->filled('nb_points_acces') && $this->nb_points_acces > 0 && empty($this->marque_AP)) {
                        $validator->errors()->add(
                            'marque_AP',
                            'La marque des points d\'accès est requise si des points d\'accès existent.'
                        );
                    }
                    break;
                    
                case 'equipements_wan':
                    if ($this->filled('baies_presentes') && $this->baies_presentes == true) {
                        if (empty($this->quantite_baies) || $this->quantite_baies <= 0) {
                            $validator->errors()->add(
                                'quantite_baies',
                                'La quantité de baies est requise si des baies sont présentes.'
                            );
                        }
                    }
                    break;
                    
                case 'environnement_energie':
                    if ($this->filled('circuit_ondule') && $this->circuit_ondule == true) {
                        if (empty($this->onduleur_central_fonctionnel) && empty($this->onduleur_monoposte_fonctionnel)) {
                            $validator->errors()->add(
                                'onduleur_central_fonctionnel',
                                'Au moins un type d\'onduleur doit être fonctionnel si le circuit est ondulé.'
                            );
                        }
                    }
                    break;
                    
                case 'inventaire_actifs':
                    if ($this->filled('equipements') && is_array($this->equipements)) {
                        foreach ($this->equipements as $index => $equipement) {
                            if (isset($equipement['PoE']) && $equipement['PoE'] == true && empty($equipement['type'])) {
                                $validator->errors()->add(
                                    "equipements.{$index}.type",
                                    "Le type d'équipement est requis pour les équipements PoE."
                                );
                            }
                        }
                    }
                    break;
            }
        });
    } 
}

