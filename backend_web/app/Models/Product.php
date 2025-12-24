<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Pastikan nama tabel sesuai dengan di database (misal: products atau iphones)
    // Jika nama tabel di HeidiSQL adalah 'iphones', tambahkan baris ini:
    protected $table = 'iphones';

    protected $fillable = [
        'model',
        'storage',
        'price',
        'color',
        'image',
    ];
}
