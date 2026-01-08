<?php

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Jobs\CreateDatabase;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    // Aquí le decimos qué columnas extra (custom) tiene nuestra tabla tenants
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'user_limit', // <--- Importante para tu requerimiento
        ];
    }


 // Campos que se pueden llenar masivamente
    protected $fillable = ['id', 'tenancy_db_name', 'db_node_id', 'is_existing_db', 'data'];

    public function getDatabaseHostConfig(): array
    {
        $node = $this->db_node;

        // Si hay un nodo asignado, usamos sus credenciales
        if ($node) {
            return [
                'host' => $node->host,
                'port' => $node->port,
                'username' => $node->username,
                'password' => $node->password,
                // 'database' lo pone el paquete automáticamente usando 'tenancy_db_name'
            ];
        }

        // Si no hay nodo (es local), retornamos array vacío para que use los defaults del .env
        return [];
    }

    public function db_node()
    {
        return $this->belongsTo(DbNode::class, 'db_node_id');
    }
}