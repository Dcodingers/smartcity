<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan ini

class Member extends Model
{
    use HasFactory;

    /**
     * Mendefinisikan relasi "one-to-many" ke model Car.
     * Satu Member bisa memiliki banyak Car.
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
