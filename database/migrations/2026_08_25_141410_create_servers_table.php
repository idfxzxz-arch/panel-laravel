<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->string('hostname')->unique();
            $table->string('ip_address')->unique();
            $table->string('os')->nullable();
            $table->string('kernel')->nullable();
            $table->string('cpu')->nullable();
            $table->string('ram')->nullable();
            $table->string('disk')->nullable();
            
            // Installed Services
            $table->string('php_version')->nullable();
            $table->string('php_fpm_status')->default('unknown');
            $table->string('nginx_version')->nullable();
            $table->string('nginx_status')->default('unknown');
            $table->string('mariadb_version')->nullable();
            $table->string('mariadb_status')->default('unknown');
            $table->string('git_version')->nullable();
            $table->string('certbot_version')->nullable();
            
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servers');
    }
};
