<?php

namespace App\Jobs;

use Stancl\Tenancy\Jobs\CreateDatabase;
use Stancl\Tenancy\Database\DatabaseManager; // <--- Importante


class CreateTenantDatabase extends CreateDatabase
{
    // Agregamos el argumento $databaseManager para que sea compatible
    public function handle(DatabaseManager $databaseManager)
    {

        
        // Si el usuario marcó "is_existing_db", NO CREAMOS NADA.
        if ($this->tenant->is_existing_db) {
            \Log::info("Saltando creación de DB para: " . $this->tenant->id);
            return true;
        }

        // Si es nueva, pasamos el manager al padre
        return parent::handle($databaseManager);
    }
}