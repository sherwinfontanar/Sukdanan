<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A snapshot is a point-in-time copy of a student_measurement row,
     * taken when an order item is created. It allows the tailor to tweak
     * measurements per order without affecting the student's saved profile.
     *
     * student_measurement_id is nullable: if the source profile is later
     * deleted, historical snapshots (and their orders) remain intact.
     */
    public function up(): void
    {
        Schema::create('measurement_snapshots', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(\Illuminate\Support\Facades\DB::raw('gen_random_uuid()'));
            $table->uuid('student_measurement_id')->nullable();
            $table->foreign('student_measurement_id')
                  ->references('id')
                  ->on('student_measurements')
                  ->nullOnDelete();
 
            // Mirror of all measurement columns (same fields as student_measurements)
            $table->decimal('sl', 6, 2)->nullable();
            $table->decimal('b', 6, 2)->nullable();
            $table->decimal('l', 6, 2)->nullable();
            $table->decimal('h', 6, 2)->nullable();
            $table->decimal('ah', 6, 2)->nullable();
            $table->decimal('sleeve', 6, 2)->nullable();
            $table->decimal('bc', 6, 2)->nullable();
            $table->decimal('n', 6, 2)->nullable();
            $table->decimal('stv', 6, 2)->nullable();
            $table->decimal('f', 6, 2)->nullable();
            $table->decimal('w', 6, 2)->nullable();
            $table->decimal('paa', 6, 2)->nullable();
            $table->decimal('tuhod', 6, 2)->nullable();
            $table->decimal('bagtak', 6, 2)->nullable();
            $table->decimal('cn', 6, 2)->nullable();
 
            $table->timestamp('snapped_at')->useCurrent();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('measurement_snapshots');
    }
};
