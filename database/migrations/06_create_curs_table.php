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
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('centre_id')->constrained('centres')->onDelete('restrict')->onUpdate('cascade');
            $table->string('nom', 150);
            $table->date('data_inici');
            $table->date('data_fi')->nullable();
            $table->string('horari', 100)->nullable();
            $table->text('objectius')->nullable();
            $table->boolean('actiu')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
