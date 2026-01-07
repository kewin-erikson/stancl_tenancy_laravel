<?php

namespace App\Observers;

use App\Models\User;
use Exception;

class UserObserver
{

    public function creating(User $user): void
    {
        // 1. Obtenemos el límite configurado para ESTE tenant actual
        // La función tenant() accede a los datos de la sesión actual del cliente
        $limit = tenant('user_limit'); 
        
        // 2. Contamos cuántos usuarios existen ya en esta base de datos
        $currentCount = User::count();

        // 3. Si ya llegó o pasó el límite, bloqueamos la creación
        if ($currentCount >= $limit) {
            // Esto detendrá el proceso y mostrará error
            throw new Exception("¡Alto ahí! Tu plan solo permite {$limit} usuarios.");
        }
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
