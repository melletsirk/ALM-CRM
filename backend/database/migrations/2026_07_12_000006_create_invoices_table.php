<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operation_id')->constrained('operations')->restrictOnDelete();
            $table->foreignId('client_id')->constrained('clients')->restrictOnDelete();
            $table->string('invoice_number')->nullable(); // número de factura (se asigna al facturar)
            $table->decimal('amount', 12, 2);             // monto total = price_client de la cotización
            $table->enum('status', ['pendiente', 'facturado', 'cobrado'])->default('pendiente');
            $table->date('issued_at')->nullable();         // fecha de emisión
            $table->date('paid_at')->nullable();           // fecha de cobro
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
