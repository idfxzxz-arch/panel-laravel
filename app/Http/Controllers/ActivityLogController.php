<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Gate;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        // Only Super Admin can view activity logs
        abort_unless(auth()->user()->hasRole('Super Admin'), 403, 'Unauthorized access.');

        $query = Activity::with(['causer', 'subject'])->latest();

        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%")
                  ->orWhere('event', 'like', "%{$request->search}%")
                  ->orWhereHasMorph('causer', [\App\Models\User::class], function($q) use ($request) {
                      $q->where('name', 'like', "%{$request->search}%");
                  });
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        $activities = $query->paginate(20)->withQueryString();

        return view('activity-logs.index', compact('activities'));
    }
}
