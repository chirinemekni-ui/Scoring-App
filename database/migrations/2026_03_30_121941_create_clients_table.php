<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {

            $table->string('ID_CLIENT', 20)->primary();

            $table->string('CIN', 20);
            $table->string('NOM', 50);
            $table->string('PRENOM', 50);

            $table->string('EMAIL', 100)->nullable();
            $table->string('TELEPHONE', 20)->nullable();

            $table->date('DATE_NAISSANCE')->nullable();

            $table->string('ADRESSE', 200)->nullable();
            $table->string('VILLE', 50)->nullable();
            $table->string('PROFESSION', 50)->nullable();
            $table->string('SECTEUR_ACTIVITE', 50)->nullable();

            $table->decimal('REVENU_MENSUEL', 12, 2)->nullable();

            $table->date('DATE_OUVERTURE_RELATION')->nullable();

            $table->string('TYPE_CLIENT', 30)->nullable();
            $table->string('STATUT', 30)->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};