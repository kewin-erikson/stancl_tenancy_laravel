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

    // $tenant = new \App\Models\Tenant();
    // $tenant->db_node_id = $this->t_node_id;
    // dd($tenant->getDatabaseHostConfig());
    $rules = [
        't_id' => 'required|unique:tenants,id|alpha_dash',
        't_domain' => 'required|alpha_dash',
    ];

    if ($this->t_existing) {
        $rules['t_db'] = 'required';
    }

    $this->validate($rules);

    $dbName = $this->t_existing ? $this->t_db : 'gesthor_' . $this->t_id;

    // 1. CREAMOS la instancia pero SIN disparar eventos todavía
    $tenant = Tenant::make([
        'id' => $this->t_id,
        'tenancy_db_name' => $dbName,
        'db_node_id' => $this->t_node_id ?: null,
        'is_existing_db' => (bool) $this->t_existing,
    ]);

    // 2. FORZAMOS la carga de la relación del nodo
    // Esto asegura que getDatabaseHostConfig() tenga datos
    if ($tenant->db_node_id) {
        $tenant->load('db_node');
    }

    // 3. GUARDAMOS (Aquí es donde se disparan los eventos con la data lista)
    $tenant->save();

    // 4. CREAMOS EL DOMINIO
    $tenant->domains()->create([
        'domain' => $this->t_domain . '.lvh.me'
    ]);

    $this->reset(['t_id', 't_domain', 't_db', 't_existing']);
    session()->flash('success', "Tenant creado con éxito.");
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
