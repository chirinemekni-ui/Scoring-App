<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_scores', function (Blueprint $table) {

            $table->id();

            // CLIENTS uses VARCHAR2 PK → ID_CLIENT
            $table->string('client_id', 20);

            // SCORES uses numeric ID (OK)
            $table->unsignedBigInteger('score_id');

            $table->decimal('score_total', 5, 2);

            $table->string('niveau_risque', 20);

            $table->json('detail_scores')->nullable();

            $table->unsignedBigInteger('created_by');

            $table->timestamps();

            // 🔥 FIXED FOREIGN KEYS

            $table->foreign('client_id')
                ->references('ID_CLIENT')
                ->on('CLIENTS')
                ->onDelete('cascade');

            $table->foreign('score_id')
                ->references('ID')
                ->on('SCORES')
                ->onDelete('cascade');

            $table->foreign('created_by')
                ->references('ID')
                ->on('USERS')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_scores');
    }
};
