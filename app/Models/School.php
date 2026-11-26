<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class School extends Model
{
    use HasFactory;

    protected $table = 'schools';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'level',
        'district',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    // Relationships
    public function estates()
    {
        return $this->belongsToMany(
            Estate::class,
            'estate_schools',
            'school_id',
            'estate_id'
        )->withPivot('distance_km');
    }

    // Scopes
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }
}
