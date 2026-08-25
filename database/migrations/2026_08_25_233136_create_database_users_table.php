<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('database_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            
            $table->string('username')->unique();
            $table->string('password'); // hashed or encrypted for panel management? Usually we don't store plain, but for control panels sometimes it's reset-only.
            
            $table->timestamps();
        });

        // Pivot table for User <-> Database privileges
        Schema::create('database_database_user', function (Blueprint $table) {
            $table->foreignId('database_id')->constrained()->cascadeOnDelete();
            $table->foreignId('database_user_id')->constrained()->cascadeOnDelete();
            $table->string('privileges')->default('ALL PRIVILEGES');
            $table->primary(['database_id', 'database_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('database_database_user');
        Schema::dropIfExists('database_users');
    }
};
