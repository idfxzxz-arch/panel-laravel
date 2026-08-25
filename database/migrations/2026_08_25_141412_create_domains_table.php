<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            
            $table->string('domain')->unique();
            $table->string('type')->default('Primary Domain'); // Primary Domain, Addon Domain, Subdomain, Alias
            $table->string('document_root');
            
            $table->string('status')->default('Active');
            $table->string('ssl_status')->default('None'); // None, Valid, Expiring, Expired, Error
            $table->string('dns_status')->default('Unknown'); // Correct, Mismatch, Missing, Unknown
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
