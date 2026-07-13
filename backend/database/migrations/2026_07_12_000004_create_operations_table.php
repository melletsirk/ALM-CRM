<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('quotations')->restrictOnDelete();
            $table->foreignId('client_id')->constrained('clients')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('operation_code')->unique(); // ej: ALM-2026-0001
            $table->string('shipping_company')->nullable();    // naviera
            $table->string('international_agent')->nullable(); // agente internacional
            $table->string('bl_number')->nullable();           // Bill of Lading
            $table->string('dam_number')->nullable();          // Declaración Aduanera
            $table->enum('status', [
                'preparacion',
                'en_transito',
                'aduanas',
                'entregado',
                'finalizado',
            ])->default('preparacion');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
