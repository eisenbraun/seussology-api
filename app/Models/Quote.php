<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    public $timestamps = false;

    protected $fillable = ['text', 'book_id'];

    protected $hidden = ['book_id'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
