<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahkan import ini
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable {
    // Tambahkan HasFactory di sini
    use HasApiTokens, HasFactory, Notifiable; 

    protected $fillable = [
        'name', 'email', 'password', 'role', 
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}