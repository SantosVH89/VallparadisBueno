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
        Schema::create('renovacions_uniformitat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('usuaris')->onDelete('cascade')->onUpdate('cascade');
            $table->date('data_renovacio');
            $table->foreignId('professional_entrega_id')->constrained('usuaris')->onDelete('restrict')->onUpdate('cascade');
            $table->text('material_entregat');
            $table->string('arxiu_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renovacions_uniformitat');
    }
};
