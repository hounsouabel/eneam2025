<?php

namespace Database\Seeders;

use App\Models\Exercer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExercerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Exercer::create([
            'user_id' => 90,
            'ufr_id' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
