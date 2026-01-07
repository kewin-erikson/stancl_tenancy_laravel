<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan; // Importante

class CreateTenant extends Component
{
    // Variables del formulario
    public $name;       // ID del tenant (ej: empresa1)
    public $domain;     // Dominio (ej: empresa1.localhost)
    public $limit = 5;  // Límite por defecto
    public $password;   // Password para el admin del tenant
    public $tenants = [];

    public function mount()
    {
        $this->tenants = Tenant::all();
    }

    public function save()
    {
        $centralDomain = env('CENTRAL_DOMAIN', 'localhost');
        // Validaciones
        $this->validate([
            'name' => 'required|alpha_dash|unique:tenants,id', // Solo letras y guiones
            'domain' => 'required|unique:domains,domain',
            'limit' => 'required|integer|min:1',
            'password' => 'required|min:8',
        ]);

        // 1. Crear el Tenant en la DB Central
        $tenant = Tenant::create([
            'id' => $this->name,
            'user_limit' => $this->limit,
            // Guardamos el password en la 'data' del tenant para usarlo en el Seeder luego
            'admin_password' => $this->password, 
        ]);

        // 2. Asignar el dominio
        $tenant->domains()->create([
            'domain' => "$this->domain.$centralDomain"
        ]);

        // Limpiar campos y avisar
        $this->reset();
        // 3. Forzamos el seeding manualmente justo después de crear el dominio
        // Esto garantiza que se ejecute sin depender de los eventos del config
        // Artisan::call('tenants:seed', [
        //     '--tenants' => $tenant->id
        // ]);
        session()->flash('success', "¡Cliente {$tenant->id} creado exitosamente!");
    }

    public function render()
    {
        return view('livewire.create-tenant');
    }
}