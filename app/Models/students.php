<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class students extends Model
{
    use HasUuids;
 
    protected $fillable = [
        'name',
        'contact_number',
        'school_level',
    ];
 
    protected $casts = [
        'school_level' => school_level::class,
    ];
 
    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------
 
    /**
     * All saved measurement profiles for this student.
     */
    public function measurements(): HasMany
    {
        return $this->hasMany(student_measurements::class);
    }
 
    /**
     * The most recently created measurement profile.
     */
    public function latestMeasurement(): HasMany
    {
        return $this->hasMany(student_measurements::class)->latestOfMany();
    }
 
    /**
     * All orders placed for this student.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(orders::class);
    }
 
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------
 
    /**
     * Returns the valid item types (garments) for this student's school level.
     *
     * @return string[]
     */
    public function allowedItemTypes(): array
    {
        return match ($this->school_level) {
            school_level::JhsBoy  => ['polo'],
            school_level::JhsGirl => ['blouse', 'skirt'],
            school_level::ShsGirl => ['blouse', 'skirt'],
            school_level::ShsBoy  => ['polo', 'pants'],
        };
    }
 
    /**
     * Returns the measurement field names relevant to this student's school level.
     *
     * @return string[]
     */
    public function relevantMeasurementFields(): array
    {
        return match ($this->school_level) {
            school_level::JhsBoy  => ['sl', 'b', 'l', 'h', 'ah', 'sleeve', 'bc', 'n'],
            school_level::JhsGirl => ['sl', 'b', 'h', 'stv', 'f', 'l', 'ah', 'sleeve', 'bc', 'w'],
            school_level::ShsGirl => ['sl', 'b', 'f', 'h', 'l', 'ah', 'sleeve', 'bc', 'w'],
            school_level::ShsBoy  => ['sl', 'b', 'l', 'h', 'ah', 'sleeve', 'bc', 'w', 'paa', 'tuhod', 'bagtak', 'cn'],
        };
    }
}
