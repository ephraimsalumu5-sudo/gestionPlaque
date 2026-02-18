<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infractions', function (Blueprint $table) {
            $table->id();
            $table->string('license_plate'); // La plaque concernée
            $table->string('type');          // Type d'infraction (vitesse, stationnement, etc.)
            $table->text('description')->nullable();
            $table->string('image_path')->nullable(); // Chemin de la photo preuve
            
            // Relation avec l'agent qui a créé le signalement
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('status')->default('en_attente'); // en_attente, validée, rejetée
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infractions');
    }
};