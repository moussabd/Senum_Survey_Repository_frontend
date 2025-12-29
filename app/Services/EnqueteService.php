<?php

namespace App\Services;

use App\Models\Enquete;
use App\Models\Etablissement;
use App\Models\InformationsGenerales;
use App\Models\Connectivite;
use App\Models\CaracteristiquesBatiment;
use App\Models\InfrastructureReseau;
use App\Models\WIFI;
use App\Models\Cablage;
use App\Models\EquipementsWAN;
use App\Models\EnvironnementEnergie;
use App\Models\ObjectifsConnectivite;
use App\Models\Inventaire;
use App\Models\EquipementsReseauActifs;
use App\Models\EquipementsPassifs;
use App\Models\EquipementsEnergie;
use App\Models\Image;
use App\Models\HistoriqueModification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EnqueteService
{
    protected $historyService;
    protected $storageService;
    
    public function __construct(HistoryService $historyService, StorageService $storageService) {
        $this->historyService = $historyService; 
        $this->storageService = $storageService; 
    }

    public function createEnquete(int $agentId, array $data): Enquete {
        return DB::transaction(function() use ($agentId, $data) {
            $enquete = Enquete::create([
                'date_creation' => $data['date_creation'],
                'statut'  => 'brouillon',
                'agent_id'  => $agentId,
                'etablissement_id'  => $data['etablissement_id'],
                'numero'  => $this->generateEnqueteNumber(),
                'raison_duplication'  => $data['raison_duplication'] ?? null
            ]);

            $this->historyService->recordCreation($enquete->id, $agentId, $data);

            return $enquete;
        });
    }

    public function recordSubmission(Enquete $enquete, int $userId){
        return DB::transaction(function() use ($enquete, $userId) {
            $enquete->save();

            $this->historyService->recordSubmission($enquete->id, $userId);

            return $enquete;
        }); 
    }

    public function duplicateEnquete(Enquete $source, int $userId): Enquete {
        return DB::transaction(function () use ($source, $userId) {
            $newEnquete = $source->replicate();
            $newEnquete->statut = 'brouillon';
            $newEnquete->date_creation = now();
            $newEnquete->date_validation = null;
            $newEnquete->numero = $this->generateEnqueteNumber();
            $newEnquete->version = ($source->version ?? 1)+1;
            $newEnquete->enquete_source_id = $source->id;
            $newEnquete->save();

            $this->duplicateRelations($source, $newEnquete);
            $this->historyService->recordDuplication(
                $newEnquete->id, $userId, $source->id
            );
            return $newEnquete;
        });
    }

    private function duplicateRelations($source, $destination, array $excludedRelations = []): void
    {
        $excludedRelations = array_merge([
            'historiqueModifications',
            'agent',
            'etablissement',
            'fournisseurs',
            'images',
        ], $excludedRelations);

        foreach ($source->getRelations() as $relation => $related) {
            if (in_array($relation, $excludedRelations)) {
                continue;
            }

            if ($related instanceof Collection) {
                foreach ($related as $item) {
                    $newItem = $item->replicate();
                    $newItem->enquete_id = $destination->id;
                    $newItem->save();

                    // Dupliquer les sous-relations si nécessaire
                    if (method_exists($item, 'getRelations')) {
                        $this->duplicateRelations($item, $newItem);
                    }
                }
            } elseif ($related instanceof Model) {
                $newRelation = $related->replicate();
                $newRelation->enquete_id = $destination->id;
                $newRelation->save();
            }
        }

        // Traiter les relations many-to-many séparément
        if ($source->fournisseurs) {
            $destination->fournisseurs()->attach($source->fournisseurs->pluck('id'));
        }

        // Dupliquer les images avec nouveaux fichiers
        if ($source->images) {
            foreach ($source->images as $image) {
                $newPath = $this->storageService->duplicateFile($image->nom_fichier, 'enquetes/images', 'public');
                
                if ($newPath) {
                    $newImage = $destination->images()->create([
                        'nom_fichier' => $newPath,
                        'nom_original' => $image->nom_original,
                        'type_fichier' => $image->type_fichier,
                        'taille' => $this->storageService->getFileSize($newPath, 'public'),
                        'date_upload' => now(),
                        'categorie' => $image->categorie,
                        'description' => $image->description,
                    ]);

                    if($image->thumbnail_path) {
                        $newThumbnailPath = $this->storageService->duplicateFile(
                            $image->thumbnail_path,
                            'enquetes/images',
                            'public'
                        );

                        if($newThumbnailPath) {
                            $newImage->update(['thumbnail_path' => $newThumbnailPath]);
                        }
                    }
            }
            }
        }

        if ($source->infrastructureReseau && $source->infrastructureReseau->cablage) {
            $cablage = $source->infrastructureReseau->cablage;

            if ($cablage->fichier_schema) {
                $newSchemaPath = $this->storageService->duplicateFile(
                    $cablage->fichier_schema,
                    'enquetes/schemas',
                    'public'
                );

                if ($newSchemaPath && $destination->infrastructureReseau && $destination->infrastructureReseau->cablage) {
                    $destination->infrastructureReseau->cablage->update([
                        'fichier_schema' => $newSchemaPath
                    ]);
                }
            }
        }
    }

    public function updateSection(Enquete $enquete, string $section, Request $request): array {
        DB::beginTransaction();
        try {
            $modifications = [];
            $imagesCount = 0;

            switch($section) {
                case 'informations_generales':
                    $modifications = $this->updateInformationsGenerales($enquete, $request);
                    break;

                case 'connectivite':
                    $modifications = $this->updateConnectivite($enquete, $request);
                    break;

                case 'caracteristiques_batiment':
                    $modifications = $this->updateCaracteristiquesBatiment($enquete, $request);
                    break;

                case 'wifi':
                    $modifications = $this->updateWifi($enquete, $request);
                    break;

                case 'cablage':
                    $modifications = $this->updateCablage($enquete, $request);
                    break;

                case 'equipements_wan':
                    $modifications = $this->updateEquipementsWAN($enquete, $request);
                    break;

                case 'environnement_energie':
                    $modifications = $this->updateEnvironnementEnergie($enquete, $request);
                    break;

                case 'objectifs_connectivite':
                    $modifications = $this->updateObjectifsConnectivite($enquete, $request);
                    break;

                case 'images':
                    $result = $this->updateImages($enquete, $request);
                    $modifications = $result['modifications'];
                    $imagesCount = $result['images_count'];
                    break;

                case 'fournisseurs':
                    $modifications = $this->updateFournisseurs($enquete, $request);
                    break;

                case 'inventaire_actifs':
                    $modifications = $this->updateInventaireActifs($enquete, $request);
                    break;

                case 'inventaire_passifs':
                    $modifications = $this->updateInventairePassifs($enquete, $request);
                    break;
                
                case 'inventaire_energie':
                    $modifications = $this->updateInventaireEnergie($enquete, $request);
                    break;

                default:
                    throw new \Exception("Section inconnue: {$section}");
            }
            DB::commit();

            return [
                'success' => true,
                'modifications' => $modifications,
                'images_count' => $imagesCount
            ];
        } catch(\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function updateInformationsGenerales(Enquete $enquete, Request $request): array {
       $validated = $request->validated();

       $anciennesValeurs = [];
       $nouvellesValeurs = [];

        $informations = $enquete->informationsGenerales;
        if($informations) {
            $anciennesValeurs = $informations->toArray();

            foreach($validated as $key => $value) {
               if($key !== 'section' && $informations->$key !== $value) {
                    $nouvellesValeurs[$key] = $value;
                    $informations->$key = $value;
               }
            }
            $informations->save();
        } else {
            $informations = InformationsGenerales::create(array_merge(
                array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
                ['enquete_id' => $enquete->id]
            ));
            $nouvellesValeurs = $validated;
        }

        return [
            'action' => 'Mise à jour des informations Générales',
            'details' => 'Modification des informatoins du directeur',
            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,
            'section' => 'informations_generales'
        ];
        // $modifications = $this->historyService->detectChanges(
        //     $informations,
        //     $validated
        // );

        // $informations->fill($validated);
        // $informations->save();

        // if(!empty($modifications)) {
        //     $this->historyService->recordSectionUpdate(
        //         $enquete->id,
        //         auth()->id(),
        //         'informations_generales',
        //         $modifications
        //     );
        // }

        // return $modifications;
    }


    private function updateConnectivite(Enquete $enquete, Request $request): array
{
    $validated = $request->validated();
    
    $anciennesValeurs = [];
    $nouvellesValeurs = [];
    
    if ($enquete->connectivite) {
        $connect = $enquete->connectivite;
        $anciennesValeurs = $connect->toArray();
        
        foreach ($validated as $key => $value) {
            if ($key !== 'section' && $connect->$key != $value) {
                $nouvellesValeurs[$key] = $value;
                $connect->$key = $value;
            }
        }
        
        $connect->save();
    } else {
        $connect = Connectivite::create(array_merge(
            array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
            ['enquete_id' => $enquete->id]
        ));
        $nouvellesValeurs = $validated;
    }
    
    return [
        'action' => 'Mise à jour de la connectivité',
        'details' => 'Modification des informations de connectivité',
        'anciennes_valeurs' => $anciennesValeurs,
        'nouvelles_valeurs' => $nouvellesValeurs,
        'section' => 'connectivite',
    ];
}

private function updateCaracteristiquesBatiment(Enquete $enquete, Request $request): array {
       $validated = $request->validated();

       $anciennesValeurs = [];
       $nouvellesValeurs = [];

        $caracteristiques = $enquete->caracteristiquesBatiment;
        if($caracteristiques) {
            $anciennesValeurs = $caracteristiques->toArray();

            foreach($validated as $key => $value) {
               if($key !== 'section' && $caracteristiques->$key !== $value) {
                    $nouvellesValeurs[$key] = $value;
                    $caracteristiques->$key = $value;
               }
            }
            $caracteristiques->save();
        } else {
            $caracteristiques = CaracteristiquesBatiment::create(array_merge(
                array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
                ['enquete_id' => $enquete->id]
            ));
            $nouvellesValeurs = $validated;
        }

        return [
            'action' => 'Mise à jour des caractéristiques du bâtiment',
            'details' => 'Modification des caractéristiques du bâtiment',
            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,
            'section' => 'caracteristiques_batiment'
        ];
}

private function updateWifi(Enquete $enquete, Request $request): array {
    if(!$enquete->infrastructureReseau) {
        $infra = InfrastructureReseau::create([
            'enquete_id' => $enquete->id
        ]);
    } else {
        $infra = $enquete->infrastructureReseau;
    }

    $validated = $request->validated();

    if (isset($validated['noms_SSID']) && is_string($validated['noms_SSID'])) {
        $validated['noms_SSID'] = json_encode(
            array_filter(explode(',', $validated['noms_SSID']))
        );
    }

    if (isset($validated['zones_faible_couverture']) && is_string($validated['zones_faible_couverture'])) {
        $validated['zones_faible_couverture'] = json_encode(
            array_filter(explode(',', $validated['zones_faible_couverture']))
        );
    }

    $anciennesValeurs = [];
    $nouvellesValeurs = [];

    if($infra->wifi) {
        $wifi = $infra->wifi;
        $anciennesValeurs = $wifi->toArray();

        foreach($validated as $key => $value) {
           if($key !== 'section' && $wifi->$key != $value) {
                $nouvellesValeurs[$key] = $value;
                $wifi->$key = $value;
           }
        }
         $wifi->save();
    } else {
        $wifi = WIFI::create(array_merge(
            array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
            ['infrastructure_reseau_id' => $infra->id]
        ));
        $nouvellesValeurs = $validated;
    }

    return [
        'action' => 'Mise à jour de la section WIFI',
        'details' => 'Modification de la configuration WIFI',
        'anciennes_valeurs' => $anciennesValeurs,
        'nouvelles_valeurs' => $nouvellesValeurs,
        'section' => 'wifi'
    ];
}

private function updateCablage(Enquete $enquete, Request $request): array
    {
        // S'assurer que l'infrastructure réseau existe
        if (!$enquete->infrastructureReseau) {
            $infra = InfrastructureReseau::create(['enquete_id' => $enquete->id]);
        } else {
            $infra = $enquete->infrastructureReseau;
        }
        
        $validated = $request->validated();
        
        $anciennesValeurs = [];
        $nouvellesValeurs = [];
        
        if ($infra->cablage) {
            $cablage = $infra->cablage;
            $anciennesValeurs = $cablage->toArray();
            
            foreach ($validated as $key => $value) {
                if ($key !== 'section' && $cablage->$key != $value) {
                    $nouvellesValeurs[$key] = $value;
                    $cablage->$key = $value;
                }
            }
            
            $cablage->save();
        } else {
            $cablage = Cablage::create(array_merge(
                array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
                ['infrastructure_id' => $infra->id]
            ));
            $nouvellesValeurs = $validated;
        }
        
        return [
            'action' => 'Mise à jour des informations de câblage',
            'details' => 'Modification des données de câblage réseau',
            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,
            'section' => 'cablage',
        ];
    
}


    /**
     * Mettre à jour les équipements WAN
     */
    private function updateEquipementsWAN(Enquete $enquete, Request $request): array
    {
        // S'assurer que l'infrastructure réseau existe
        if (!$enquete->infrastructureReseau) {
            $infra = InfrastructureReseau::create(['enquete_id' => $enquete->id]);
        } else {
            $infra = $enquete->infrastructureReseau;
        }
        
        $validated = $request->validated();
        
        $anciennesValeurs = [];
        $nouvellesValeurs = [];
        
        if ($infra->equipementsWAN) {
            $wan = $infra->equipementsWAN;
            $anciennesValeurs = $wan->toArray();
            
            foreach ($validated as $key => $value) {
                if ($key !== 'section' && $wan->$key != $value) {
                    $nouvellesValeurs[$key] = $value;
                    $wan->$key = $value;
                }
            }
            
            $wan->save();
        } else {
            $wan = EquipementsWAN::create(array_merge(
                array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
                ['infrastructure_id' => $infra->id]
            ));
            $nouvellesValeurs = $validated;
        }
        
        return [
            'action' => 'Mise à jour des équipements WAN',
            'details' => 'Modification des équipements réseau étendus',
            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,
            'section' => 'equipements_wan',
        ];
    }

    private function updateEnvironnementEnergie(Enquete $enquete, Request $request): array {
        if(!$enquete->infrastructureReseau) {
        $infra = InfrastructureReseau::create([
            'enquete_id' => $enquete->id
        ]);
        } else {
            $infra = $enquete->infrastructureReseau;
        }

        $validated = $request->validated();

        $anciennesValeurs = [];
        $nouvellesValeurs = [];

        if($infra->environnementEnergie) {
            $energie = $infra->environnementEnergie;
            $anciennesValeurs = $energie->toArray();

            foreach($validated as $key => $value) {
               if($key !== 'section' && $energie->$key != $value) {
                    $nouvellesValeurs[$key] = $value;
                    $energie->$key = $value;
               }
            }
             $energie->save();
        } else {
            $energie = EnvironnementEnergie::create(array_merge(
                array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
                ['infrastructure_reseau_id' => $infra->id]
            ));
            $nouvellesValeurs = $validated;
        }

        return [
            'action' => 'Mise à jour de l\'environnement énergétique',
            'details' => 'Modification des informations sur l\'environnement énergétique',
            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,
            'section' => 'environnement_energie'
        ];
    }

    private function updateObjectifsConnectivite(Enquete $enquete, Request $request): array {
       $validated = $request->validated();

       $anciennesValeurs = [];
       $nouvellesValeurs = [];

        $objectifs = $enquete->objectifsConnectivite;
        if($objectifs) {
            $anciennesValeurs = $objectifs->toArray();

            foreach($validated as $key => $value) {
               if($key !== 'section' && $objectifs->$key !== $value) {
                    $nouvellesValeurs[$key] = $value;
                    $objectifs->$key = $value;
               }
            }
            $objectifs->save();
        } else {
            $objectifs = ObjectifsConnectivite::create(array_merge(
                array_filter($validated, fn($key) => $key !== 'section', ARRAY_FILTER_USE_KEY),
                ['enquete_id' => $enquete->id]
            ));
            $nouvellesValeurs = $validated;
        }

        return [
            'action' => 'Mise à jour des objectifs de connectivité',
            'details' => 'Modification des objectifs de connectivité',
            'anciennes_valeurs' => $anciennesValeurs,
            'nouvelles_valeurs' => $nouvellesValeurs,
            'section' => 'objectifs_connectivite'
        ];
    }

    private function updateImages(Enquete $enquete, Request $request): array {
        $validated = $request->validated();
        $deletedCount = 0;
        if (isset($validated['supprimer_images'])) {
            foreach($validated['supprimer_images'] as $imageId) {
                $image = Image::find($imageId);
                if ($image && $image->enquete_id === $enquete->id) {
                    $this->storageService->deleteFile(
                        $image->nom_fichier,
                        'public'
                    );
                    if( $image->thumbnail_path) {
                        $this->storageService->deleteFile($image->thumbnail_path, 'public');
                    }
                    $image->delete();
                    $deletedCount++;
                }
            }
        }
        $imagesCount = 0;
        if($request->hasFile('images')) {
            foreach($request->file('images') as $file) {
                $fileInfo = $this->storageService->storeFile($file,'enquetes/images', 'public');
                if($fileInfo) {
                Image::create([
                    'enquete_id' => $enquete->id,
                    'nom_fichier' => $fileInfo['path'],
                    'nom_original' => $fileInfo['original_name'],
                    'type_fichier' => $fileInfo['mime_type'],
                    'taille' => $fileInfo['size'],
                    'date_upload' => now(),
                    'categorie' => $validated['categorie'],
                    'description' => $validated['description'] ?? null,
                    'thumbnail_path' => $fileInfo['thumbnail_path'] ?? null,
                ]);
                $imagesCount++;
            }
            }
        }

        return [
            'modifications' => [
                'action' => 'Mise à jour des images',
                'details' => 'Ajout/Suppression d\'images associées à l\'enquête',
                'categorie' => $validated['categorie'],
                'nombre_images_ajoutees' => $imagesCount,
                'nombre_images_supprimees' => $deletedCount,
                'section' => 'images'
            ],
            'images_count' => $imagesCount,
        ];
    }

    private function updateFournisseurs(Enquete $enquete, Request $request): array {
        $validated = $request->validated();
        $anciensFournisseurs = $enquete->fournisseurs->pluck('id')->toArray();
        $nouveauxFournisseurs = $validated['fournisseurs'] ?? [];

        $syncData = [];
        foreach ($nouveauxFournisseurs as $fournisseurId) {
            $syncData[$fournisseurId] = [
                'services' => isset($validated['services'][$fournisseurId]) ? json_encode($validated['services'][$fournisseurId]) : null,
            ];
        }

        $enquete->fournisseurs()->sync($syncData);
        return [
            'action' => 'Mise à jour des fournisseurs',
            'details' => 'Modification des fournisseurs associés à l\'enquête',
            'anciens_fournisseurs' => $anciensFournisseurs,
            'nouveaux_fournisseurs' => $nouveauxFournisseurs,
            'section' => 'fournisseurs'
        ];
    }

    private function updateInventaireActifs(Enquete $enquete, Request $request): array {
        // Implémentation similaire aux autres sections
        $validated = $request->validated();
        if(!$enquete->inventaire) {
            $inventaire = Inventaire::create([
                'enquete_id' => $enquete->id
            ]);
        } else {
            $inventaire = $enquete->inventaire;
        }

        $inventaire->equipementsReseauActifs()->delete();

        $equipementsCount = 0;
        if (isset($validated['equipements']) && is_array($validated['equipements'])) {
            foreach ($validated['equipements'] as $equipementData) {
                EquipementsReseauActifs::create(array_merge(
                    $equipementData,
                    ['inventaire_id' => $inventaire->id]
                ));
                $equipementsCount++;
            }
        }
        return [
            'action' => 'Mise à jour de l\'inventaire des équipements réseau actifs',
            'details' => 'Modification des équipements réseau actifs dans l\'inventaire',
            'nombre_equipements_ajoutes' => $equipementsCount,
            'section' => 'inventaire_actifs'
        ];
    }

    private function updateInventairePassifs(Enquete $enquete, Request $request): array {
        // Implémentation similaire aux autres sections
        $validated = $request->validated();
        if(!$enquete->inventaire) {
            $inventaire = Inventaire::create([
                'enquete_id' => $enquete->id
            ]);
        } else {
            $inventaire = $enquete->inventaire;
        }

       $inventaire->equipementsPassifs()->delete();

        $equipementsCount = 0;
        if (isset($validated['equipements']) && is_array($validated['equipements'])) {
            foreach ($validated['equipements'] as $equipementData) {
                EquipementsPassifs::create(array_merge(
                    $equipementData,
                    ['inventaire_id' => $inventaire->id]
                ));
                $equipementsCount++;
            }
        }
        return [
            'action' => 'Mise à jour de l\'inventaire des équipements passifs',
            'details' => 'Modification des équipements passifs dans l\'inventaire',
            'nombre_equipements_ajoutes' => $equipementsCount,
            'section' => 'inventaire_passifs'
        ];
    }

    private function updateInventaireEnergie(Enquete $enquete, Request $request): array {
        // Implémentation similaire aux autres sections
        $validated = $request->validated();
        if(!$enquete->inventaire) {
            $inventaire = Inventaire::create([
                'enquete_id' => $enquete->id
            ]);
        } else {
            $inventaire = $enquete->inventaire;
        }

       $inventaire->equipementsEnergie()->delete();

        $equipementsCount = 0;
        if (isset($validated['equipements']) && is_array($validated['equipements'])) {
            foreach ($validated['equipements'] as $equipementData) {
                EquipementsEnergie::create(array_merge(
                    $equipementData,
                    ['inventaire_id' => $inventaire->id]
                ));
                $equipementsCount++;
            }
        }
        return [
            'action' => 'Mise à jour de l\'inventaire des équipements énergie',
            'details' => 'Modification des équipements énergie dans l\'inventaire',
            'nombre_equipements_ajoutes' => $equipementsCount,
            'section' => 'inventaire_energie'
        ];
    }

    public function deleteEnquete(Enquete $enquete, int $userId): bool {
        return DB::transaction(function () use ($enquete, $userId ) {
            $this->historyService->recordDeletion($enquete->id, $userId);

            return $enquete->delete();
        });
    }

    public function restoreEnquete(Enquete $enquete, int $userId): bool {
        return DB::transaction(function() use ($enquete, $userId) {
             $restored = $enquete->restore();

            if ($restored) {
                // Enregistrer la restauration dans l'historique
                $this->historyService->recordRestoration($enquete->id, $userId);
            }

            return $restored;
        });
    }

    public function forceDeleteEnquete(Enquete $enquete) : bool {
        return DB::transaction(function() use ($enquete) {
            $this->deleteEnqueteFiles($enquete);
            HistoriqueModification::where('enquete_id', $enquete->id)->forceDelete();
            $enquete->fournisseurs()->detach();
            return $enquete->forceDelete();
        });
    }

    private function deleteEnqueteFiles(Enquete $enquete): void {
        foreach($enquete->images as $image) {
             $this->storageService->deleteFile(
                $image->nom_fichier, 'public'
            );

            if( $image->thumbnail_path) {
                 $this->storageService->deleteFile($image->thumbnail_path, 'public');
            }
        }

        if ($enquete->infrastructureReseau && $enquete->infrastructureReseau->cablage) {
            $cablage = $enquete->infrastructureReseau->cablage;

            if($cablage->fichier_schema) {
                $this->storageService->deleteFile($cablage->fichier_schema, 'public');
            }
        }

        if ($enquete->documents) {
            foreach ($enquete->documents as $document) {
                 $this->storageService->deleteFile($cablage->chemin_fichier, 'public');
            }
        }
    }

    private function generateEnqueteNumber(): string
    {
        $year = date('Y');
        $month = date('m');
        
        do {
            $random = Str::upper(Str::random(6));
            $numero = "ENQ-{$year}{$month}-{$random}";
        } while (Enquete::where('numero', $numero)->exists());

        return $numero;
    }

    public function canBeModified(Enquete $enquete): bool {
        return in_array($enquete->statut, ['brouillon', 'rejete']) && !$enquete->trashed();
    }

    public function canBeDeleted(Enquete $enquete): bool
    {
        return in_array($enquete->statut, ['brouillon', 'rejete']);
    }

    public function canBeDuplicated(Enquete $enquete): bool
    {
        return !$enquete->trashed();
    }

   public function getAvailableEtablissementsForUser(User $user)
{
    // Admin : tous les établissements
    if ($user->isAdmin()) {
        return Etablissement::orderBy('nom')->get();
    }

    // Agent
    return Etablissement::where(function ($query) use ($user) {

        // 1️⃣ Établissements sans aucune enquête
        $query->whereDoesntHave('enquetes')

        // 2️⃣ OU établissements avec une enquête de l’agent non finalisée
        ->orWhereHas('enquetes', function ($q) use ($user) {
            $q->where('agent_id', $user->id)
              ->whereNotIn('statut', ['valide', 'rejete']);
        });

    })
    ->orderBy('nom')
    ->get();
}


    public function getStatistics(Enquete $enquete): array
    {
        $completion = $this->calculateCompletion($enquete);
        
        return [
            'completion' => $completion,
            'sections_completed' => $this->getCompletedSections($enquete),
            'sections_missing' => $this->getMissingSections($enquete),
            'last_update' => $enquete->updated_at,
            'days_since_creation' => $enquete->created_at->diffInDays(now()),
            'has_images' => $enquete->images()->count() > 0,
            'images_count' => $enquete->images()->count(),
            'images_total_size' => $this->getImagesTotalSize($enquete),
            'has_inventaire' => $enquete->inventaire()->exists(),
            'can_be_submitted' => $completion >= 80,
        ];
    }

    private function getImagesTotalSize(Enquete $enquete): int
    {
        return $enquete->images->sum('taille');
    }

    private function calculateCompletion(Enquete $enquete): int
    {
        $sections = [
            'informationsGenerales' => 10,
            'connectivite' => 10,
            'caracteristiquesBatiment' => 15,
            'infrastructureReseau' => 25,
            'objectifsConnectivite' => 15,
            'inventaire' => 15,
            'images' => 5,
            'fournisseurs' => 5,
        ];

        $total = 0;
        $completed = 0;

        foreach ($sections as $section => $weight) {
            $total += $weight;
            
            if ($this->isSectionComplete($enquete, $section)) {
                $completed += $weight;
            }
        }

        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }

    private function isSectionComplete(Enquete $enquete, string $section): bool
    {
        switch ($section) {
            case 'infrastructureReseau':
                return $enquete->infrastructureReseau && 
                       $enquete->infrastructureReseau->wifi &&
                       $enquete->infrastructureReseau->cablage &&
                       $enquete->infrastructureReseau->equipementsWAN &&
                       $enquete->infrastructureReseau->environnementEnergie;
            
            case 'inventaire':
                return $enquete->inventaire && 
                       $enquete->inventaire->equipementsReseauActifs()->count() > 0;
            
            case 'images':
                return $enquete->images()->count() >= 3; // Au moins 3 images
            
            case 'fournisseurs':
                return $enquete->fournisseurs()->count() > 0;
            
            default:
                return $enquete->{$section}()->exists();
        }
    }

    /**
     * Obtenir les sections complétées
     */
    private function getCompletedSections(Enquete $enquete): array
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

        return array_filter($sections, function ($section) use ($enquete) {
            return $this->isSectionComplete($enquete, $section);
        });
    }

    /**
     * Obtenir les sections manquantes
     */
    private function getMissingSections(Enquete $enquete): array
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

        return array_filter($sections, function ($section) use ($enquete) {
            return !$this->isSectionComplete($enquete, $section);
        });
    }

    /**
     * Nettoyer les fichiers orphelins (fichiers sans enquête associée)
     */
    public function cleanupOrphanedFiles(): array
    {
        $directories = [
            'enquetes/images',
            'enquetes/schemas',
            'enquetes/documents',
        ];

        $deletedFiles = [];

        foreach ($directories as $directory) {
            $files = $this->storageService->listFiles($directory, 'public');
            
            foreach ($files as $file) {
                $filename = basename($file);
                
                // Vérifier si le fichier est référencé dans la base de données
                $isReferenced = DB::table('images')
                    ->where('nom_fichier', $file)
                    ->exists() ||
                    DB::table('cablages')
                    ->where('fichier_schema', $file)
                    ->exists();
                
                if (!$isReferenced) {
                    if ($this->storageService->deleteFile($file, 'public')) {
                        $deletedFiles[] = $file;
                    }
                }
            }
        }

        return $deletedFiles;
    }

    /**
     * Exporter les données d'une enquête
     */
    public function exportEnquete(Enquete $enquete): array
    {
        return [
            'enquete' => $enquete->toArray(),
            'informations_generales' => $enquete->informationsGenerales?->toArray(),
            'connectivite' => $enquete->connectivite?->toArray(),
            'caracteristiques_batiment' => $enquete->caracteristiquesBatiment?->toArray(),
            'infrastructure_reseau' => $enquete->infrastructureReseau?->toArray(),
            'objectifs_connectivite' => $enquete->objectifsConnectivite?->toArray(),
            'inventaire' => $enquete->inventaire?->toArray(),
            'images' => $enquete->images->map(function ($image) {
                return [
                    'nom_original' => $image->nom_original,
                    'categorie' => $image->categorie,
                    'description' => $image->description,
                    'url' => $this->storageService->getUrl($image->nom_fichier, 'public'),
                ];
            })->toArray(),
            'fournisseurs' => $enquete->fournisseurs->toArray(),
            'historique' => $this->historyService->getFormattedHistory($enquete),
        ];
    }
}

