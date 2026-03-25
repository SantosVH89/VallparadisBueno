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
        Schema::create('recursos_professionals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('usuaris')->onDelete('cascade')->onUpdate('cascade');
            $table->string('taquilla_num', 20)->nullable();
            $table->string('clau_codi', 50)->nullable();
            $table->string('talla_samarreta', 10)->nullable();
            $table->string('talla_pantalons', 10)->nullable();
            $table->string('talla_sabata', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recursos_professionals');
    }
};
