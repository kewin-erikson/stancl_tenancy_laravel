<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tenant;
use App\Models\DbNode;

class TenantManager extends Component
{
    // ... (Variables de Nodos igual que antes)
    public $node_name, $node_host, $node_user, $node_pass, $node_port = 3306;

    // Variables Tenant
    public $t_id, $t_domain, $t_db, $t_node_id;
    public $t_existing = false; // El checkbox

    public function saveTenant()
    {
        // Validación básica
        $rules = [
            't_id' => 'required|unique:tenants,id|alpha_dash', // solo letras, numeros y guiones
            't_domain' => 'required|alpha_dash',
        ];

       // Solo pedimos el nombre de la DB si el check es True
        if ($this->t_existing) {
            $rules['t_db'] = 'required';
        }

        $this->validate($rules);

        // LÓGICA DE NOMBRE DE DB
        // Si es existente, usamos lo que escribió el usuario ($this->t_db)
        // Si es nueva, usamos el ID del tenant automáticamente ($this->t_id)
        $dbName = $this->t_existing ? $this->t_db : 'tenant_' . $this->t_id;
        // Si no es existente, generamos el nombre automático

        $tenant = Tenant::create([
            'id' => $this->t_id,
            'tenancy_db_name' => $dbName,
            'db_node_id' => $this->t_node_id ?: null, // Si está vacío, null
            'is_existing_db' => $this->t_existing,
        ]);

        $tenant->domains()->create([
            'domain' => $this->t_domain . '.lvh.me'
        ]);

        // Resetear campos
        $this->reset(['t_id', 't_domain', 't_db', 't_existing']);
        
        session()->flash('success', "Tenant '{$this->t_id}' creado correctamente en la base de datos '$dbName'.");
    }

    // ... (El resto de saveNode y render se queda igual)
    public function saveNode() 
    {
        // ... tu lógica de guardar nodo
        DbNode::create([
            'name' => $this->node_name,
            'host' => $this->node_host,
            'username' => $this->node_user,
            'password' => $this->node_pass,
            'port' => $this->node_port,
        ]);
        $this->reset(['node_name', 'node_host', 'node_user', 'node_pass']);
    }

    public function render()
    {
        return view('livewire.tenant-manager', [
            'tenants' => Tenant::with('domains', 'db_node')->latest()->get(),
            'nodes' => DbNode::all()
        ]);
    }
}
