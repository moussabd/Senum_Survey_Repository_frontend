<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Traits\EnqueteTrait;

class Enquete extends Model
{
    use SoftDeletes, EnqueteTrait, HasFactory;

    protected $table = 'enquetes';
    
    protected $fillable = [
        'numero',
        'date_creation',
        'statut',
        'agent_id',
        'etablissement_id',
        'date_validation',
        'validateur_id',
        'version',
        'enquete_source_id',
        'raison_duplication',
    ];
    
    protected $casts = [
        'date_creation' => 'date',
        'date_validation' => 'datetime',
    ];
    
    protected $appends = [
        'statut_label',
        'temps_ecoule',
        'progression',
        'completion'
    ];

    // Relations
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id') ->withDefault([
            'nom' => 'Non attribué',
            'prenom' => '',
            'matricule' => null,
        ]);
    }

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function informationsGenerales()
    {
        return $this->hasOne(InformationsGenerales::class);
    }

    public function connectivite()
    {
        return $this->hasOne(Connectivite::class);
    }

    public function caracteristiquesBatiment()
    {
        return $this->hasOne(CaracteristiquesBatiment::class);
    }

    public function infrastructureReseau()
    {
        return $this->hasOne(InfrastructureReseau::class);
    }

    public function objectifsConnectivite()
    {
        return $this->hasOne(ObjectifsConnectivite::class);
    }

    public function inventaire()
    {
        return $this->hasOne(Inventaire::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function fournisseurs()
    {
        return $this->belongsToMany(Fournisseur::class, 'enquete_fournisseur')
            ->withPivot('services')
            ->withTimestamps();
    }

    public function historiqueModifications()
    {
        return $this->hasMany(HistoriqueModification::class);
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function source()
    {
        return $this->belongsTo(Enquete::class, 'enquete_source_id');
    }

    public function duplicates()
    {
        return $this->hasMany(Enquete::class, 'enquete_source_id');
    }

    /**
     * Obtenir les sections complétées
     */
    public function getSectionsCompletedAttribute(): array
    {
        $sections = [
            'informationsGenerales',
            'connectivite',
            'caracteristiquesBatiment',
            'infrastructureReseau',
            'objectifsConnectivite',
            'inventaire',
            'images',
            'fournisseurs',
        ];

        return array_filter($sections, function ($section) {
            return $this->isSectionComplete($section);
        });
    }

    /**
     * Obtenir les sections manquantes
     */
    public function getSectionsMissingAttribute(): array
    {
        $sections = [
            'informationsGenerales',
            'connectivite',
            'caracteristiquesBatiment',
            'infrastructureReseau',
            'objectifsConnectivite',
            'inventaire',
            'images',
            'fournisseurs',
        ];

        return array_filter($sections, function ($section) {
            return !$this->isSectionComplete($section);
        });
    }
}