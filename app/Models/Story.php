<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Story extends Model
{
    public $timestamps = false;

    protected $fillable = ['title', 'description', 'book_id'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class)->orderBy('characters.id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }
}
