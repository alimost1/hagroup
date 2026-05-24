<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('ice')->nullable()->comment('Identifiant Commun de lEntreprise');
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'processed', 'completed', 'rejected'])->default('pending');
            $table->decimal('total_estimate', 10, 2)->nullable();
            $table->string('reference')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
