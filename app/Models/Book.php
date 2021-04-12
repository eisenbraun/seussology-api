<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    // protected $hidden = ['pivot'];

    public function characters () {
        return $this->belongsToMany(Character::class);
    }

    public function quotes () {
        return $this->hasMany(Quote::class);
    }
}
