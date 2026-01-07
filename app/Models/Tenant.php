<?php

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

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

    public function getDatabaseHostConfig(): array
    {
        // Si el tenant tiene un nodo asignado, usamos sus datos. 
        // Si no (null), Laravel usará por defecto la conexión 'mysql' del .env
        $node = $this->db_node; 

        if (!$node) {
            return [
                'host' => config('database.connections.mysql.host'),
                'username' => config('database.connections.mysql.username'),
                'password' => config('database.connections.mysql.password'),
                'port' => config('database.connections.mysql.port'),
            ];
        }

        return [
            'host' => $node->host,
            'username' => $node->username,
            'password' => $node->password,
            'port' => $node->port,
        ];
    }

    public function db_node()
    {
        return $this->belongsTo(DbNode::class, 'db_node_id');
    }
}