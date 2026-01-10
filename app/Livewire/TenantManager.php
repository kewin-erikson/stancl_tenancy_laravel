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
    $rules = [
        't_id' => 'required|unique:tenants,id|alpha_dash',
        't_domain' => 'required|alpha_dash',
    ];

    if ($this->t_existing) {
        $rules['t_db'] = 'required';
        $rules['t_node_id'] = 'required';
    }

    $this->validate($rules);

    $dbName = $this->t_existing ? $this->t_db : 'gesthor_' . $this->t_id;

    // IMPORTANTE: Crear el tenant CON el nodo pre-cargado
    $tenant = new Tenant([
        'id' => $this->t_id,
        'tenancy_db_name' => $dbName,
        'db_node_id' => $this->t_node_id ?? null,
        'is_existing_db' => (bool) $this->t_existing,
    ]);

    // Pre-cargar el nodo ANTES de save() para que los eventos lo tengan disponible
    if ($tenant->db_node_id) {
        $tenant->setRelation('db_node', DbNode::find($tenant->db_node_id));
    }

    $tenant->save();

    // Crear dominio
    $tenant->domains()->create([
        'domain' => $this->t_domain . '.lvh.me'
    ]);

    $this->reset(['t_id', 't_domain', 't_db', 't_node_id', 't_existing']);
    session()->flash('success', "Tenant '{$tenant->id}' creado exitosamente.");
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
