<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   /**
     * Each row = one garment type in an order (polo, blouse, skirt, or pants).
     * Quantity allows ordering multiples of the same garment.
     *
     * Valid item_type values per school level:
     *   jhs_boy  → polo
     *   jhs_girl → blouse, skirt
     *   shs_girl → blouse, skirt
     *   shs_boy  → polo, pants
     *
     * Enforce valid combinations in the application layer (or via a DB check
     * constraint added in a future migration once all levels are confirmed).
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(\Illuminate\Support\Facades\DB::raw('gen_random_uuid()'));
            $table->uuid('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
 
            $table->uuid('measurement_snapshot_id');
            $table->foreign('measurement_snapshot_id')
                  ->references('id')
                  ->on('measurement_snapshots')
                  ->restrictOnDelete();
 
            $table->enum('item_type', ['polo', 'blouse', 'skirt', 'pants']);
            $table->unsignedSmallInteger('quantity')->default(1);
 
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
