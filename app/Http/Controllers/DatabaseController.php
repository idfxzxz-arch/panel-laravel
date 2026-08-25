<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\Database;
use App\Services\DatabaseService;
use Illuminate\Http\Request;

class DatabaseController extends Controller
{
    public function store(Request $request, Website $website, DatabaseService $dbService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:64|unique:databases,name',
        ]);

        // Standardize db name with website prefix
        $dbName = str_replace(['-', '.'], '_', $website->slug) . '_' . $validated['name'];
        
        // Ensure uniqueness again after prefix
        if (Database::where('name', $dbName)->exists()) {
            return back()->with('error', 'Database name already exists.');
        }

        $success = $dbService->createDatabase($dbName);

        if ($success) {
            Database::create([
                'website_id' => $website->id,
                'name' => $dbName,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci'
            ]);
            return back()->with('success', "Database {$dbName} created successfully.");
        }

        return back()->with('error', 'Failed to create database on the server.');
    }
}
