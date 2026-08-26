<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\Domain;
use App\Models\Database;
use App\Models\User;
use App\Models\Server;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'websites' => Website::count(),
            'domains' => Domain::count(),
            'databases' => Database::count(),
            'users' => User::count(),
        ];

        $recentWebsites = Website::with('server:id,hostname', 'owner:id,name')
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'domain', 'status', 'ssl_enabled', 'server_id', 'created_by']);

        $server = Server::first(['hostname', 'ip_address', 'nginx_status', 'mariadb_status', 'php_version']);

        return view('dashboard', compact('stats', 'recentWebsites', 'server'));
    }
}
