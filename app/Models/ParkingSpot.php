<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan ini

class ParkingSpot extends Model
{
    use HasFactory;

    /**
     * Mendefinisikan relasi "one-to-many" ke model ParkingLog.
     * Satu ParkingSpot bisa memiliki banyak catatan parkir.
     */
    public function parkingLogs(): HasMany
    {
        return $this->hasMany(ParkingLog::class);
    }
}
