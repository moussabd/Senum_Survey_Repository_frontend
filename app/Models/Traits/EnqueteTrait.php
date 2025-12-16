<?php

namespace App\Models\Traits;

use Illuminate\Support\Str;

trait EnqueteTrait {

    public static function bootEnqueteTrait() {
        static::creating(function ($enquete) {
            if(empty($enquete->numero)) {
                $enquete->numero = $enquete->generateEnqueteNumber();
            }
        });
    }

    public function generateEnqueteNumber(): string {
        $year = date('Y');
        $month = date('m');

        do {
            $random = Str::upper(Str::random(6));
            $numero = "ENQ-{$year}{$month}-{$random}";
        } while (self::where('numero', $numero)->exists());

        return $numero;
    }

    public static function getStatutLabels(): array {
        return [
            'brouillon' => 'Brouillon',
            'en_cours' => 'En cours de validation',
            'valide' => 'Validée',
            'rejete' => 'Rejetée',
        ];
    }

    public function getStatutLabelAttribute(): string {
        $labels = self::getStatutLabels();
        return $labels[$this->statut] ?? $this->statut;
    }

    public function loadFullRelations() {
        return $this->load([
            'agent:id,nom,prenom,email',
            'etablissement:id,nom,type,adresse,type_etablissement,telephone,email',
            'informationsGenerales',
            'connectivite',
            'caracteristiquesBatiment',
            'infrastructureReseau.wifi',
            'infrastructureReseau.cablage',
            'infrastructureReseau.equipementsWAN',
            'infrastructureReseau.environnementEnergie',
            'objectifsConnectivite',
            'inventaire.equipementsReseauActifs',
            'inventaire.equipementsPassifs',
            'inventaire.equipementsEnergie',
            'images',
            'fournisseurs:id,nom',
            'historiqueModifications.utilisateur:id,nom,prenom'
        ]);
    }

    public function loadForEdit() {
        return $this->load([
            'informationsGenerales',
            'connectivite',
            'caracteristiquesBatiment',
            'infrastructureReseau.wifi',
            'infrastructureReseau.equipementsWAN',
            'infrastructureReseau.environnementEnergie',
            'objectifsConnectivite',
            'inventaire.equipementsReseauActifs',
            'inventaire.equipementsPassifs',
            'inventaire.equipementsEnergie',
            'images',
            'fournisseurs'
        ]);
    }

    public function isValidated(): bool {
        return $this->statut === 'valide';
    }

    public function canBeSubmitted(): bool {
        return $this->statut === 'brouillon';
    }

    public function canBeValidated(): bool {
        return $this->statut === 'en_cours';
    }

    public function canBeRejected(): bool {
        return in_array($this->statut, ['en_cours', 'brouillon']);
    }

    public function canBeDeleted(): bool {
        return $this->statut === 'brouillon';
    }

    public function validate(): bool
    {
        return $this->update([
            'statut' => 'valide',
            'date_validation' => now(),
            'validateur_id' => auth()->id(),
        ]);
    }

    /**
     * Rejeter l'enquête
     */
    public function reject(): bool
    {
        return $this->update([
            'statut' => 'rejete',
            'date_validation' => now(),
            'validateur_id' => auth()->id(),
        ]);
    }

    public function isComplete(): bool {
        $requiredSections = [
            'informationsGenerales',
            'connectivite',
            'caracteristiquesBatiment',
            'infrastructureReseau',
            'objectifsConnectivite'
        ];

        foreach ($requiredSections as $section) {
            if (!$this->$section) {
                return false;
            }
        }

        if ($this->infrastructureReseau) {
            $requiredSubsections = [
                'wifi',
                'cablage',
                'equipementsWAN',
                'environnementEnergie'
            ];

            foreach($requiredSubsections as $section) {
                if (!$this->infrastructureReseau->$subsection) {
                    return false;
                }
            }
        }

        return true;
    }

    public function scopeSearch($query, $search) {
        return $query->where(function($q) use ($search) {
            $q->where('id', 'like', "%{$search}%")
            ->orWhere('numero', 'like', "%{$search}%")
            ->orWhereHas('etablissement', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%");
            })
             ->orWhereHas('etablissement', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
                
            });
        });
    }

    public function scopeActive ($query) {
        return $query->whereIn('statut', ['brouillon', 'en_cours']);
    }

    public function scopeCompleted($query) {
        return $query->whereIn('statut', ['valide', 'rejete']);
    }

    public function getTempsEcouleAttribute(): string {
        return $this->created_at->diffForHumans();
    }

    public function getProgressionAttribute(): int {
        $sections = [
            'informationsGenerales' => 10,
            'connectivite' => 10,
            'caracteristiquesBatiment' => 15,
            'infrastructureReseau' => 25,
            'objectifsConnectivite' => 15,
            'inventaire' => 15,
            'images' => 5,
            'fournisseurs' => 5
        ];

        $total = 0;
        $completed = 0;

        foreach ($sections as $section => $weight) {
            $total += $weight;

            if($this->isSectionComplete($section)) {
                $completed += $weight;
            }
        }

        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }

    private function isSectionComplete(string $section): bool
    {
        switch ($section) {
            case 'infrastructureReseau':
                return $this->infrastructureReseau && 
                       $this->infrastructureReseau->wifi &&
                       $this->infrastructureReseau->cablage &&
                       $this->infrastructureReseau->equipementsWAN &&
                       $this->infrastructureReseau->environnementEnergie;
            case 'inventaire':
                return $this->inventaire && 
                       $this->inventaire->equipementsReseauActifs()->count() > 0;
            default:
                return $this->{$section}()->exists();
        }
    }
}