<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Estate extends Model
{
    use HasFactory;

    protected $table = 'estates';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'code',
        'title',
        'property_type',
        'district',
        'address',
        'price_vnd',
        'area_m2',
        'bedrooms',
        'bathrooms',
        'status',
        'legal_status',
        'direction',
        'furnishing',
        'latitude',
        'longitude',
        'description',
        'listed_at',
    ];

    protected $casts = [
        'price_vnd' => 'integer',
        'area_m2' => 'float',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'listed_at' => 'date',
    ];

    // Relationships
    public function amenities()
    {
        return $this->belongsToMany(
            Amenity::class,
            'estate_amenities',
            'estate_id',
            'amenity_id'
        );
    }

    public function schools()
    {
        return $this->belongsToMany(
            School::class,
            'estate_schools',
            'estate_id',
            'school_id'
        )->withPivot('distance_km');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPropertyType($query, $type)
    {
        return $query->where('property_type', $type);
    }

    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }

    public function scopePriceRange($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price_vnd', [$minPrice, $maxPrice]);
    }

    public function scopeAreaRange($query, $minArea, $maxArea)
    {
        return $query->whereBetween('area_m2', [$minArea, $maxArea]);
    }

    public function scopeNearby($query, $latitude, $longitude, $radiusKm = 5)
    {
        $latOffset = $radiusKm / 111;
        $lngOffset = $radiusKm / (111 * cos(deg2rad($latitude)));

        return $query->whereBetween('latitude', [$latitude - $latOffset, $latitude + $latOffset])
                     ->whereBetween('longitude', [$longitude - $lngOffset, $longitude + $lngOffset]);
    }
}
