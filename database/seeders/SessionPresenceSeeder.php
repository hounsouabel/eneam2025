<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\SessionPresence;
use Illuminate\Support\Str;

class SessionPresenceSeeder extends Seeder
{
    public function run()
    {
        foreach (range(1, 10) as $i) {
            SessionPresence::create([
                'session_id' => Str::uuid(),
                'titre' => 'Session ' . $i,
                'date_debut' => now()->subDays(rand(1, 10))->format('Y-m-d H:i:s'),
                'date_fin' => now()->addHours(1)->format('Y-m-d H:i:s'),
            ]);
        }
    }
}
