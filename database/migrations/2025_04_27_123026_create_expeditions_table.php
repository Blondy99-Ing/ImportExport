<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expeditions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_suivi_colis')->unique();
            $table->string('emplacement_actuel')->nullable();
            $table->string('ville_origine')->nullable();
            $table->string('pays_origine')->nullable();
            $table->string('ville_destination')->nullable();
            $table->string('pays_destination')->nullable();
            $table->date('date_ramassage')->nullable();
            $table->time('heure_ramassage')->nullable();
            $table->date('date_depart')->nullable();
            $table->time('heure_depart')->nullable();
            $table->date('date_livraison_prevue')->nullable();
            $table->string('delai_livraison_prevue')->nullable();
            $table->string('statut')->nullable();

             // Clés étrangères
             $table->foreignId('id_colis')->nullable()->constrained('colis')->nullOnDelete();
             $table->foreignId('id_expediteur')->nullable()->constrained('expediteurs')->nullOnDelete();
             $table->foreignId('id_destinataire')->nullable()->constrained('destinataires')->nullOnDelete();
             
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expeditions');
    }
};
