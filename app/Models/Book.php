<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'publisher',
        'publication_year',
        'description',
        'cover_image_path',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected static function booted()
    {
        static::updating(function ($book) {

            if (
                $book->isDirty('cover_image_path') &&
                $book->getOriginal('cover_image_path')
            ) {

                Storage::disk('s3')
                    ->delete($book->getOriginal('cover_image_path'));
            }
        });

        static::deleting(function ($book) {

            if ($book->cover_image_path) {

                Storage::disk('s3')
                    ->delete($book->cover_image_path);
            }
        });
    }
}