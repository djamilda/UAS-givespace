<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara masal (mass assignment).
     */
    protected $fillable = [
        'hari',
        'persentase_bar',
        'is_active',
    ];
}