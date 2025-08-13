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
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('phone');
            $table->string('email')->unique();
            $table->enum('poste', [
                'logistique',
                'comptabilité',
                'réception',
                'vente',
                'direction'
            ]);
            $table->enum('role', [
                "Ouvrier polyvalent", 
                "employé polyvalent",
                "comptable",
                "assistant du régional manager",
                "régional manager"
            ]);
            $table->decimal('salaire', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
