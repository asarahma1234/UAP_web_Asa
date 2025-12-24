<?php

namespace App\Models;

// 1. Import HasFactory yang tadinya hilang
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Pastikan ini ada untuk Sanctum

class User extends Authenticatable
{
    // 2. Gunakan Trait yang sudah di-import
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Saya menghapus method getJWTIdentifier dan getJWTCustomClaims
    // karena kita menggunakan Sanctum, bukan JWT Tymon.
}
