<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExchangeOffer extends Model
{
    protected $fillable = [
        'book_request_id',
        'offered_book_id',
        'title',
        'subject_id',
        'condition',
        'image',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        return Str::startsWith($this->image, ['https://', 'http://'])
            ? $this->image
            : Storage::disk('public')->url($this->image);
    }

    public function bookRequest()
    {
        return $this->belongsTo(BookRequest::class);
    }

    public function offeredBook()
    {
        return $this->belongsTo(Book::class, 'offered_book_id');
    }
}
