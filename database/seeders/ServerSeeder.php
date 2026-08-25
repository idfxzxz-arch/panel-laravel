<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Server;

class ServerSeeder extends Seeder
{
    public function run(): void
    {
        Server::updateOrCreate(
            ['hostname' => 'localhost'],
            [
                'ip_address' => '127.0.0.1',
                'os' => 'Ubuntu 24.04',
                'php_version' => '8.2',
                'nginx_status' => 'active',
                'mariadb_status' => 'active',
                'status' => 'active'
            ]
        );
    }
}
