<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\SessionPresence;
use Illuminate\Support\Str;

class SessionPresenceSeeder extends Seeder
{
    public function run()
    {
            SessionPresence::create([
                'session_id' => "session_6867b7112e3bf",
                'titre' => 'Soutenance ' . 1,
                'date_debut' => now()->subDays(rand(1, 10))->format('Y-m-d H:i:s'),
                'date_fin' => now()->addHours(1)->format('Y-m-d H:i:s'),
            ]);
        
    }
}
