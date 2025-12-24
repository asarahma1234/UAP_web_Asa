<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iphone extends Model
{
    use HasFactory;

    // Menghubungkan ke tabel 'iphones' di database kamu
    protected $table = 'iphones';

    // Kolom yang boleh diisi (sesuai screenshot database)
    protected $fillable = [
        'model',
        'storage',
        'price',
        'color',
        'image',
        'stock'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
