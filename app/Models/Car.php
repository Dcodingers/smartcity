<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini

class Car extends Model
{
    use HasFactory;

    /**
     * Mendefinisikan relasi "many-to-one" ke model Member.
     * Satu Car dimiliki oleh satu Member.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
