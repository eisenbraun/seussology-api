<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Character extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'description'];

    protected $hidden = ['pivot'];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class)->orderBy('books.id');
    }

    public function stories(): BelongsToMany
    {
        return $this->belongsToMany(Story::class)->orderBy('stories.book_id')->orderBy('stories.id');
    }
}
