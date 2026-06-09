<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Measurement fields per school level / garment:
     *
     * JHS Boy  – polo : sl, b, l, h, ah, sleeve, bc, n
     * JHS Girl – blouse: sl, b, h, stv, f, l, ah, sleeve, bc
     *          – skirt : w, l, h
     * SHS Girl – blouse: sl, b, f, h, l, ah, sleeve, bc
     *          – skirt : w, l
     * SHS Boy  – polo  : sl, b, l, h, ah, sleeve, bc
     *          – pants : w, l, h, paa, tuhod, bagtak, cn
     *
     * All fields are stored as decimals (e.g. 14.25 = 14¼).
     * Unused fields for a given school level are left null.
     */
    public function up(): void
    {
        Schema::create('student_measurements', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(\Illuminate\Support\Facades\DB::raw('gen_random_uuid()'));
            $table->uuid('student_id');
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
 
            $table->string('label')->default('Default');
 
            // --- Shared upper-body fields ---
            $table->decimal('sl', 6, 2)->nullable();      // Shirt Length
            $table->decimal('b', 6, 2)->nullable();       // Bust/Breast
            $table->decimal('l', 6, 2)->nullable();       // Length (polo/blouse body)
            $table->decimal('h', 6, 2)->nullable();       // Hip
            $table->decimal('ah', 6, 2)->nullable();      // Arm Hole
            $table->decimal('sleeve', 6, 2)->nullable();  // Sleeve
            $table->decimal('bc', 6, 2)->nullable();      // Back/Chest width
            $table->decimal('n', 6, 2)->nullable();       // Neck (JHS boy only)
 
            // --- JHS/SHS girl blouse extras ---
            $table->decimal('stv', 6, 2)->nullable();     // STV (JHS girl only)
            $table->decimal('f', 6, 2)->nullable();       // Front length
 
            // --- Skirt / pants waist ---
            $table->decimal('w', 6, 2)->nullable();       // Waist
 
            // --- Pants-only fields (SHS boy) ---
            $table->decimal('paa', 6, 2)->nullable();     // PAA
            $table->decimal('tuhod', 6, 2)->nullable();   // Tuhod (knee)
            $table->decimal('bagtak', 6, 2)->nullable();  // Bagtak
            $table->decimal('cn', 6, 2)->nullable();      // CN
 
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('student_measurements');
    }
};
