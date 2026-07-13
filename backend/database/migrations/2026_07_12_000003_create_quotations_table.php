<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('incoterm', 10);          // FOB, CIF, EXW, DAP, DDP, etc.
            $table->string('port_origin');
            $table->string('port_destination');
            $table->enum('cargo_type', ['FCL', 'LCL']);
            $table->decimal('weight', 10, 2);         // toneladas
            $table->decimal('volume', 10, 2);         // m³
            $table->decimal('price_supplier', 12, 2); // costo del proveedor
            $table->decimal('price_client', 12, 2);   // precio al cliente
            // margen = price_client - price_supplier (calculado en runtime, no persistido)
            $table->enum('status', ['nueva', 'pendiente', 'aprobada'])->default('nueva');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
