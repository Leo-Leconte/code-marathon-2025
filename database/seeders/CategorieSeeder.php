<?php

namespace Database\Seeders;

use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $table = [
            "Lent",
            "Posé",
            "Modéré",
            "Entrainant",
            "Energique",
        ];

        foreach ($table as $t)
            Rythme::create(['texte' => $t]);

        $table = [
            "Inaccessible",
            "Progressif",
            "Accessible",
            "Catchy",
            "Commercial",
        ];

        foreach ($table as $t)
            Accessibilite::create(['texte' => $t]);

        $table = [
            "Une seule écoute",
            "Plusieurs écoutes",
            "Sans émotion",
            "Apprécié",
            "Sur rotation",
        ];
        foreach ($table as $t)
            Conclusion::create(['texte' => $t]);



    }

}
