<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'iphone_id',
        'quantity',
        'total_price',
        'status'
    ];

    // Relasi: Order milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Order berisi 1 Iphone
    public function iphone()
    {
        return $this->belongsTo(Iphone::class);
    }
}
