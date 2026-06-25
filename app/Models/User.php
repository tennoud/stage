<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $fillable = [
        'nom',
        'email',
        'tel',
        'password',
    ];

    
    protected $hidden = [
        'password'
    ];

    
    protected $casts = [
        'password' => 'hashed',
    ];


    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}