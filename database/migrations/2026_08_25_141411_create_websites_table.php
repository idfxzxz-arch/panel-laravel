<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('server_id')->constrained()->cascadeOnDelete();
            
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('domain')->unique();
            $table->string('root_path');
            $table->string('php_version')->nullable();
            
            // Deployment settings
            $table->string('repository')->nullable(); // company/project
            $table->string('branch')->nullable();
            $table->string('deploy_method')->default('manual');
            
            // Status & Security
            $table->string('status')->default('Active'); // Active, Suspended, Deploying, Error, Disabled
            $table->boolean('ssl_enabled')->default(false);
            
            // Ownership
            $table->foreignId('created_by')->constrained('users');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};
