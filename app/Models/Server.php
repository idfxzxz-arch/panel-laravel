<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Server extends Model
{
    protected $fillable = [
        'hostname', 'ip_address', 'os', 'kernel', 'cpu', 'ram', 'disk',
        'php_version', 'php_fpm_status', 'nginx_version', 'nginx_status',
        'mariadb_version', 'mariadb_status', 'git_version', 'certbot_version',
        'status'
    ];

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class);
    }
}
