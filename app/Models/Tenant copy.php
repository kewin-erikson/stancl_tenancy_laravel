<?php

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    // Solo columnas personalizadas que van en la tabla 'tenants' de la base central
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'db_node_id',
            'is_existing_db',
            'user_limit', 
        ];
    }

    protected $fillable = ['id', 'tenancy_db_name', 'db_node_id', 'is_existing_db', 'data', 'user_limit'];

    // Forzamos a que Laravel siempre trate esto como verdadero/falso
    protected $casts = [
        'is_existing_db' => 'boolean',
    ];

    /**
 * Este método es fundamental. 
 * Sobrescribe la configuración de la conexión antes de que Tenancy intente conectar.
 */
public function getInternalConfig(): array
{dd();
    $config = parent::getInternalConfig();
    
    // Forzamos la carga de la relación si no está cargada
    $node = $this->db_node ?? $this->db_node()->first();

    if ($node) {
        $config['database']['host'] = $node->host;
        $config['database']['username'] = $node->username;
        $config['database']['password'] = $node->password;
        $config['database']['port'] = $node->port;
        // IMPORTANTE: Asegurar el driver aquí también
        $config['database']['driver'] = 'mysql';
    }

    return $config;
}

public function getDatabaseDriver(): string
{
    return 'mysql'; // Forzamos a que siempre sepa que es MySQL
}
// public function getDatabaseHostConfig(): array
// {
//     $node = $this->db_node;

//     dd($node);
//     if ($node) {
//         return [
//             'driver' => 'mysql', // <--- ESTO ES LO QUE SOLUCIONA EL ERROR DE LA IMAGEN
//             'host' => $node->host,
//             'port' => $node->port,
//             'username' => $node->username,
//             'password' => $node->password,
//         ];
//     }

//     return [
//         'driver' => 'mysql', // Incluso para local, asegúrate de devolver el driver
//     ];
// }

    public function db_node()
    {
        return $this->belongsTo(DbNode::class, 'db_node_id');
    }
}