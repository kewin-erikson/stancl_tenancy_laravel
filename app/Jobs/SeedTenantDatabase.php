<?php

namespace App\Jobs;

use Stancl\Tenancy\Jobs\SeedDatabase;

class SeedTenantDatabase extends SeedDatabase
{
    /**
     * Ejecuta el seeder solo si NO es una base de datos existente.
     */
    public function handle()
    {
        // Si el tenant ya tiene datos (es existente), saltamos el seeding
        if ($this->tenant->is_existing_db) {
            \Log::info("Saltando Seeding para tenant: " . $this->tenant->id . " porque la DB ya existe.");
            return true;
        }

        // Si es una DB nueva, ejecutamos el seeding original
        return parent::handle();
    }
}