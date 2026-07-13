<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'user_id',
        'incoterm',
        'port_origin',
        'port_destination',
        'cargo_type',
        'weight',
        'volume',
        'price_supplier',
        'price_client',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weight'         => 'decimal:2',
            'volume'         => 'decimal:2',
            'price_supplier' => 'decimal:2',
            'price_client'   => 'decimal:2',
        ];
    }

    // ─── Atributo calculado (no persistido) ───────────────────────

    /**
     * Margen comercial = precio_cliente - costo_proveedor.
     * No se almacena en BD (PROJECT_SPEC.md).
     */
    public function getMarginAttribute(): float
    {
        return (float) $this->price_client - (float) $this->price_supplier;
    }

    // ─── Relaciones ───────────────────────────────────────────────

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function operation(): HasOne
    {
        return $this->hasOne(Operation::class);
    }
}
