<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class measurement_snapshots extends Model
{
      use HasUuids;
 
    /**
     * Snapshots are immutable records — no updated_at needed.
     * snapped_at is set automatically by the DB default (useCurrent).
     */
    public $timestamps = false;
 
    protected $fillable = [
        'student_measurement_id',
        'sl', 'b', 'l', 'h', 'ah', 'sleeve', 'bc', 'n',
        'stv', 'f', 'w',
        'paa', 'tuhod', 'bagtak', 'cn',
    ];
 
    protected $casts = [
        'sl'         => 'decimal:2',
        'b'          => 'decimal:2',
        'l'          => 'decimal:2',
        'h'          => 'decimal:2',
        'ah'         => 'decimal:2',
        'sleeve'     => 'decimal:2',
        'bc'         => 'decimal:2',
        'n'          => 'decimal:2',
        'stv'        => 'decimal:2',
        'f'          => 'decimal:2',
        'w'          => 'decimal:2',
        'paa'        => 'decimal:2',
        'tuhod'      => 'decimal:2',
        'bagtak'     => 'decimal:2',
        'cn'         => 'decimal:2',
        'snapped_at' => 'datetime',
    ];
 
    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------
 
    /**
     * The original measurement profile this snapshot was copied from.
     * Null if that profile has since been deleted.
     */
    public function sourceMeasurement(): BelongsTo
    {
        return $this->belongsTo(student_measurements::class, 'student_measurement_id');
    }
 
    /**
     * The order item this snapshot belongs to.
     */
    public function orderItem(): HasOne
    {
        return $this->hasOne(order_items::class);
    }
 
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------
 
    /**
     * Returns only the measurement fields relevant to a given garment type,
     * useful for building the tailor's print sheet.
     *
     * @return array<string, mixed>
     */
    
    public function forItemType(item_type $type): array
    {
        return collect($type->measurementFields())
            ->mapWithKeys(fn (string $field) => [$field => $this->{$field}])
            ->all();
    }
}
