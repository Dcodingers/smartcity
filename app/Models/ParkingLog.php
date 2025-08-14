<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini

class ParkingLog extends Model
{
    use HasFactory;

    /**
     * Mendefinisikan relasi ke model Car.
     * Satu ParkingLog tercatat untuk satu Car.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Mendefinisikan relasi ke model ParkingSpot.
     * Satu ParkingLog menempati satu ParkingSpot.
     */
    public function parkingSpot(): BelongsTo
    {
        return $this->belongsTo(ParkingSpot::class, 'spot_id');
    }
}
