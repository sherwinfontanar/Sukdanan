<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class orders extends Model
{
    use HasUuids;
 
    protected $fillable = [
        'student_id',
        'date_ordered',
        'total_payment',
        'down_payment',
        'remaining_balance',
        'status',
    ];
 
    protected $casts = [
        'date_ordered'      => 'date',
        'total_payment'     => 'decimal:2',
        'down_payment'      => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'status'            => order_status::class,
    ];
 
    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------
 
    public function student(): BelongsTo
    {
        return $this->belongsTo(students::class);
    }
 
    public function items(): HasMany
    {
        return $this->hasMany(order_items::class);
    }
 
    /**
     * Access all measurement snapshots for this order directly,
     * without going through each item manually.
     */
    public function measurementSnapshots(): HasManyThrough
    {
        return $this->hasManyThrough(
            measurement_snapshots::class,
            order_items::class,
            'order_id',               // FK on order_items → orders
            'id',                     // PK on measurement_snapshots
            'id',                     // PK on orders
            'measurement_snapshot_id' // FK on order_items → measurement_snapshots
        );
    }
 
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------
 
    /**
     * Recalculates and saves remaining_balance from total and down payment.
     * Call this whenever total_payment or down_payment is updated.
     */
    public function syncRemainingBalance(): static
    {
        $this->remaining_balance = max(0, $this->total_payment - $this->down_payment);
        $this->save();
 
        return $this;
    }
 
    /**
     * Advance the order to the next status in the progression.
     * Does nothing if already at the final status (claimed).
     */
    public function advanceStatus(): static
    {
        $progression = order_status::progression();
        $currentIndex = array_search($this->status, $progression);
 
        if ($currentIndex !== false && isset($progression[$currentIndex + 1])) {
            $this->status = $progression[$currentIndex + 1];
            $this->save();
        }
 
        return $this;
    }
 
    /**
     * Whether the order has been fully paid.
     */
    public function isFullyPaid(): bool
    {
        return $this->remaining_balance <= 0;
    }
}
