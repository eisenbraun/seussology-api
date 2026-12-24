<?php

namespace App\Models\V1;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A v1 book. v1 lists individual stories as books and stores the cover in `image`.
 */
class Book extends Model
{
    protected $table = 'v1_books';

    public $timestamps = false;

    protected $hidden = ['pivot'];

    /**
     * @return BelongsToMany<Character, $this>
     */
    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'v1_book_character', 'book_id', 'character_id');
    }

    /**
     * @return HasMany<Quote, $this>
     */
    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'book_id');
    }

    /**
     * v1 has always returned year_published as a string.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['year_published' => 'string'];
    }
}
