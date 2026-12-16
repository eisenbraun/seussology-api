<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    public $timestamps = false;

    protected $fillable = ['title', 'title_sort', 'year_published', 'description', 'book_cover'];

    protected $hidden = ['pivot'];

    /** Sort title for a new book: the title without a leading article. */
    public static function sortTitle(string $title): string
    {
        return preg_replace('/^(the|an|a)\s+/i', '', trim($title));
    }

    protected function casts(): array
    {
        return ['year_published' => 'integer'];
    }

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class)->orderBy('characters.id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }
}
