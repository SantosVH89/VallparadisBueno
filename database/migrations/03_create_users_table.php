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
        Schema::create('usuaris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('centre_id')->constrained('centres')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('rol_id')->constrained('rols')->onDelete('restrict')->onUpdate('cascade');
            $table->string('nom', 100);
            $table->string('cognom', 100);
            $table->string('email', 150)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('telefon', 20)->nullable();
            $table->string('correu_professional', 100)->nullable();
            $table->string('adreca')->nullable();
            $table->enum('estat_vinculacio', ['actiu_estructura', 'suplencia_habitual', 'baixa'])->default('actiu_estructura');
            $table->boolean('actiu')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('tokens_restabliment_contrasenya', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuaris');
        Schema::dropIfExists('tokens_restabliment_contrasenya');
        Schema::dropIfExists('sessions');
    }
};
