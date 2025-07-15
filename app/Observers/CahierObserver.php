<?php

namespace App\Observers;

use App\Models\Cahier;
use App\Services\StatuerPresenceService;

class CahierObserver
{
    public function created(Cahier $cahier): void
    {
        // Appelle le service après création du cahier
        app(StatuerPresenceService::class)->traiterCahier($cahier);
    }
}
