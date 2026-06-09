<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class student_measurements extends Model
{
     use HasUuids;
 
    protected $fillable = [
        'student_id',
        'label',
        // Upper-body
        'sl', 'b', 'l', 'h', 'ah', 'sleeve', 'bc', 'n',
        // Blouse extras
        'stv', 'f',
        // Skirt/pants waist
        'w',
        // Pants only
        'paa', 'tuhod', 'bagtak', 'cn',
    ];
 
    protected $casts = [
        'sl'     => 'decimal:2',
        'b'      => 'decimal:2',
        'l'      => 'decimal:2',
        'h'      => 'decimal:2',
        'ah'     => 'decimal:2',
        'sleeve' => 'decimal:2',
        'bc'     => 'decimal:2',
        'n'      => 'decimal:2',
        'stv'    => 'decimal:2',
        'f'      => 'decimal:2',
        'w'      => 'decimal:2',
        'paa'    => 'decimal:2',
        'tuhod'  => 'decimal:2',
        'bagtak' => 'decimal:2',
        'cn'     => 'decimal:2',
    ];
 
    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------
 
    public function student(): BelongsTo
    {
        return $this->belongsTo(students::class);
    }
 
    /**
     * All order-item snapshots that were copied from this measurement profile.
     */
    public function snapshots(): HasMany
    {
        return $this->hasMany(measurement_snapshots::class);
    }
 
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------
 
    /**
     * Copy this measurement profile into a new snapshot and return it.
     * The snapshot is NOT saved — call ->save() or pass it to an order item.
     */
    public function toSnapshot(): measurement_snapshots
    {
        $fields = [
            'student_measurement_id' => $this->id,
            'sl', 'b', 'l', 'h', 'ah', 'sleeve', 'bc', 'n',
            'stv', 'f', 'w', 'paa', 'tuhod', 'bagtak', 'cn',
        ];
 
        $data = ['student_measurement_id' => $this->id];
 
        foreach (['sl','b','l','h','ah','sleeve','bc','n','stv','f','w','paa','tuhod','bagtak','cn'] as $field) {
            $data[$field] = $this->{$field};
        }
 
        return new measurement_snapshots($data);
    }
}
