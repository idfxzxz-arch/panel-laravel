<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'Active')->count();
        $totalRoles = Role::count();
        $totalActivities = Activity::count();
        
        // Recent 5 activities
        $recentActivities = Activity::with(['causer', 'subject'])
            ->latest()
            ->take(6)
            ->get();

        // Recent 5 registered users
        $recentUsers = User::with('roles')
            ->latest()
            ->take(5)
            ->get();

        // Roles distribution for chart
        $rolesWithCount = Role::withCount('users')->get();
        $roleLabels = $rolesWithCount->pluck('name')->toArray();
        $roleCounts = $rolesWithCount->pluck('users_count')->toArray();

        // 7 Days Activity trend
        $days = collect();
        $activityCounts = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $days->push($date->format('D, M d'));
            $count = Activity::whereDate('created_at', $date)->count();
            $activityCounts->push($count);
        }

        // Quick system stats
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_os' => PHP_OS,
            'environment' => app()->environment(),
            'db_driver' => config('database.default'),
        ];

        return view('dashboard', compact(
            'totalUsers',
            'activeUsers',
            'totalRoles',
            'totalActivities',
            'recentActivities',
            'recentUsers',
            'roleLabels',
            'roleCounts',
            'days',
            'activityCounts',
            'systemInfo'
        ));
    }
}
