<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Car extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'model',
        'couleur',
        'nom',
        'prix',
        'ligne_images',
        'ligne_videos',
        'douane',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}