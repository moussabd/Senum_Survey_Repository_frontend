<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use Illuminate\Database\Seeder;

class EtablissementSeeder extends Seeder
{
    public function run(): void
    {
        $etablissements = [
            [
                'nom' => 'Université Cheikh Anta Diop de Dakar',
                'adresse' => 'Route de l\'Université, Dakar-Fann, Sénégal',
                'type_etablissement' => 'Université',
                'telephone' => '+221 33 825 05 05',
                'email' => 'contact@ucad.sn',
                'latitude' => 14.6928,
                'longitude' => -17.4567,
                'lien_maps' => 'https://goo.gl/maps/UCAD-Dakar',
            ],
            [
                'nom' => 'Lycée John F. Kennedy',
                'adresse' => 'Avenue John F. Kennedy, Dakar Plateau',
                'type_etablissement' => 'Lycée',
                'telephone' => '+221 33 821 20 20',
                'email' => 'secretariat@lyceejfk.sn',
                'latitude' => 14.6700,
                'longitude' => -17.4300,
                'lien_maps' => 'https://goo.gl/maps/LyceeJFK',
            ],
            [
                'nom' => 'Hôpital Principal de Dakar',
                'adresse' => 'Avenue Pasteur, Dakar',
                'type_etablissement' => 'Hôpital',
                'telephone' => '+221 33 839 50 50',
                'email' => 'direction@hopitaldakar.sn',
                'latitude' => 14.6800,
                'longitude' => -17.4400,
                'lien_maps' => 'https://goo.gl/maps/HopitalDakar',
            ],
            [
                'nom' => 'Entreprise Sonatel',
                'adresse' => 'Immeuble Sonatel, Almadies, Dakar',
                'type_etablissement' => 'Entreprise',
                'telephone' => '+221 33 839 00 00',
                'email' => 'info@sonatel.sn',
                'latitude' => 14.7200,
                'longitude' => -17.4700,
                'lien_maps' => 'https://goo.gl/maps/Sonatel',
            ],
            [
                'nom' => 'Ministère de l\'Éducation Nationale',
                'adresse' => 'Immeuble Administratif, Dakar Plateau',
                'type_etablissement' => 'Administration',
                'telephone' => '+221 33 849 50 50',
                'email' => 'contact@education.gouv.sn',
                'latitude' => 14.6650,
                'longitude' => -17.4350,
                'lien_maps' => 'https://goo.gl/maps/EducationSN',
            ],
            [
                'nom' => 'Collège Saint Michel de Thiès',
                'adresse' => 'Route de Khombole, Thiès',
                'type_etablissement' => 'Collège',
                'telephone' => '+221 33 951 10 10',
                'email' => 'college.saintmichel@thies.sn',
                'latitude' => 14.7900,
                'longitude' => -16.9200,
                'lien_maps' => 'https://goo.gl/maps/CollegeThies',
            ],
            [
                'nom' => 'École Primaire Liberté 6',
                'adresse' => 'Liberté 6 Extension, Dakar',
                'type_etablissement' => 'Ecole primaire',
                'telephone' => '+221 33 860 60 60',
                'email' => 'ecole.liberte6@education.sn',
                'latitude' => 14.7100,
                'longitude' => -17.4500,
                'lien_maps' => 'https://goo.gl/maps/EcoleLiberte',
            ],
            [
                'nom' => 'Université Gaston Berger',
                'adresse' => 'Saint-Louis, Sénégal',
                'type_etablissement' => 'Université',
                'telephone' => '+221 33 961 23 45',
                'email' => 'contact@ugb.sn',
                'latitude' => 16.0200,
                'longitude' => -16.5000,
                'lien_maps' => 'https://goo.gl/maps/UGB-SaintLouis',
            ],
        ];

        foreach ($etablissements as $etablissement) {
            Etablissement::create($etablissement);
        }

        // Créer 12 établissements supplémentaires avec factory
        Etablissement::factory()->count(12)->create();
    }
}