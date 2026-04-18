<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();

            // ❌ DON'T use foreignId (it assumes numeric "id")
            // ✔ use same type as real PK: VARCHAR2(20)
            $table->string('client_id', 20);

            $table->decimal('score_total', 5, 2)->default(0);

            $table->string('niveau_risque', 20)->default('moyen');

            $table->json('detail_scores')->nullable();

            $table->unsignedBigInteger('calculated_by');

            $table->timestamp('calculated_at')->nullable();

            $table->timestamps();

            // Foreign keys (manual)
            $table->foreign('client_id')
                ->references('ID_CLIENT')
                ->on('CLIENTS')
                ->onDelete('cascade');

            $table->foreign('calculated_by')
                ->references('ID')
                ->on('USERS')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
