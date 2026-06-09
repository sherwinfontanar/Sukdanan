<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(\Illuminate\Support\Facades\DB::raw('gen_random_uuid()'));
            $table->uuid('student_id');
            $table->foreign('student_id')->references('id')->on('students')->restrictOnDelete();
 
            $table->date('date_ordered');
            $table->decimal('total_payment', 10, 2)->default(0);
            $table->decimal('down_payment', 10, 2)->default(0);
 
            // Stored explicitly so partial payments can be recorded without
            // recomputing from scratch. Keep in sync via app logic or a DB trigger.
            $table->decimal('remaining_balance', 10, 2)->default(0);
 
            $table->enum('status', ['printed', 'sewed', 'called', 'claimed'])->default('printed');
 
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
