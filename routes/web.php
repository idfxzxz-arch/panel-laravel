<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::resource('roles', \App\Http\Controllers\RoleController::class);
    
    // Phase 3 & Server Routes
    Route::resource('servers', \App\Http\Controllers\ServerController::class);
    
    // Website specific action routes
    Route::post('websites/{website}/deploy', [\App\Http\Controllers\WebsiteController::class, 'deploy'])->name('websites.deploy');
    Route::post('websites/{website}/ssl', [\App\Http\Controllers\WebsiteController::class, 'issueSsl'])->name('websites.ssl');
    Route::post('websites/{website}/backup', [\App\Http\Controllers\WebsiteController::class, 'backup'])->name('websites.backup');
    
    Route::resource('websites', \App\Http\Controllers\WebsiteController::class);
    
    Route::post('websites/{website}/databases', [\App\Http\Controllers\DatabaseController::class, 'store'])->name('databases.store');
    Route::post('websites/{website}/database-users', [\App\Http\Controllers\DatabaseUserController::class, 'store'])->name('database-users.store');
    
    Route::resource('domains', \App\Http\Controllers\DomainController::class);
    Route::resource('subdomains', \App\Http\Controllers\SubdomainController::class);
    
    // Placeholders for future phases
    Route::get('activity-logs', function() { return 'Activity Logs placeholder'; })->name('activity-logs.index');
});

require __DIR__.'/auth.php';
