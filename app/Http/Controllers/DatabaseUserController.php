<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\DatabaseUser;
use App\Services\DatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DatabaseUserController extends Controller
{
    public function store(Request $request, Website $website, DatabaseService $dbService)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:16', // MySQL username max length is 32 (used to be 16), keep it short
            'database_id' => 'required|exists:databases,id',
        ]);

        $dbUsername = str_replace(['-', '.'], '_', $website->slug) . '_' . $validated['username'];
        $password = Str::password(16);
        
        if (DatabaseUser::where('username', $dbUsername)->exists()) {
            return back()->with('error', 'Database user already exists.');
        }

        $database = $website->databases()->find($validated['database_id']);
        
        if (!$database) {
            return back()->with('error', 'Database not found for this website.');
        }

        $success = $dbService->createDatabaseUser($dbUsername, $password);

        if ($success) {
            $user = DatabaseUser::create([
                'website_id' => $website->id,
                'username' => $dbUsername,
                'password' => $password, // Typically you'd hash this or not store it, but users might need to view it in panel
            ]);
            
            // Grant privileges
            $dbService->grantPrivileges($database->name, $dbUsername);
            
            $user->databases()->attach($database->id, ['privileges' => 'ALL PRIVILEGES']);

            return back()->with('success', "User {$dbUsername} created and linked to {$database->name}. Password: {$password}");
        }

        return back()->with('error', 'Failed to create database user on the server.');
    }
}
