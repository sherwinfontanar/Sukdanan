<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class order_items extends Model
{
    use HasUuids;
 
    protected $fillable = [
        'order_id',
        'measurement_snapshot_id',
        'item_type',
        'quantity',
    ];
 
    protected $casts = [
        'item_type' => item_type::class,
        'quantity'  => 'integer',
    ];
 
    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------
 
    public function order(): BelongsTo
    {
        return $this->belongsTo(orders::class);
    }
 
    public function measurementSnapshot(): BelongsTo
    {
        return $this->belongsTo(measurement_snapshots::class);
    }
 
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------
 
    /**
     * Returns only the measurement values relevant to this item's garment type.
     * Delegates to the snapshot so the caller doesn't need to know the field list.
     *
     * @return array<string, mixed>
     */
    public function relevantMeasurements(): array
    {
        return $this->measurementSnapshot->forItemType($this->item_type);
    }
 
    /**
     * Convenience factory: create an order item from a StudentMeasurement,
     * snapshotting it automatically. Both the snapshot and item are persisted.
     *
     * Usage:
     *   OrderItem::fromMeasurement($order, $measurement, ItemType::Blouse, qty: 2);
     */
    public static function fromMeasurement(
        orders $order,
        student_measurements $measurement,
        item_type $itemType,
        int $quantity = 1
    ): static {
        $snapshot = $measurement->toSnapshot();
        $snapshot->save();
 
        return static::create([
            'order_id'                => $order->id,
            'measurement_snapshot_id' => $snapshot->id,
            'item_type'               => $itemType,
            'quantity'                => $quantity,
        ]);
    }
}
