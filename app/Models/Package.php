<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'departure_date',
        'duration_days',
        'price',
        'quota',
        'available_quota',
        'hotel_makkah',
        'hotel_madinah',
        'airline',
        'description',
        'is_active',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}