<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salles = [
            // Salles A
            'A4',
            'A5',
            'A6',
            'A7',
            'A8',
            // Salles B
            'B1',
            'B2',
            'B3',
            'B4',
            // Salles C
            'C1',
            'C2',
            'C3',
            'C4',

            // Salles D
            'D1',
            'D2',
            'D3',
            'D4',
            'D5',
            'D6',
            'D7',
            'D8',
            // Salles R
            'R1A',
            'R1B',
            'R1C',
            'R2A',
            'R2B',
            'R2C',
            'R2D',
            'R2E',
        ];

        foreach ($salles as $salle) {
            Salle::create([
                'nom' => $salle,
                'capacite' => 50
            ]);
        }
    }
}
