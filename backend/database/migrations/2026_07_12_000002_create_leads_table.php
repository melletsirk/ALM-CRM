<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->enum('status', ['nuevo', 'contactar', 'cotizar', 'ganado'])->default('nuevo');
            $table->text('notes')->nullable();
            // FK hacia clients (se crea cuando status = ganado)
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            // FK hacia el usuario responsable
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Ahora que leads existe, agregamos la FK de clients → leads
        Schema::table('clients', function (Blueprint $table) {
            $table->foreign('lead_id')->references('id')->on('leads')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['lead_id']);
        });

        Schema::dropIfExists('leads');
    }
};
