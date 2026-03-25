<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comissions', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->date('data_inici');
            $table->string('responsable', 150);
            $table->text('descripcio')->nullable();
            $table->text('observacions')->nullable();
            $table->boolean('actiu')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comissions');
    }
};
