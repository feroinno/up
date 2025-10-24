<?php
// app/Models/Book.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'fullname',
        'type_of_book_id',
        'author_id',
        'publishing_id',
        'year_of_publish',
        'count_of_sheets',
        'count_of_items'
    ];

    protected $casts = [
        'year_of_publish' => 'integer',
        'count_of_sheets' => 'integer',
        'count_of_items' => 'integer'
    ];

    public function type()
    {
        return $this->belongsTo(TypeOfBook::class, 'type_of_book_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publishing()
    {
        return $this->belongsTo(Publishing::class);
    }

    public function actions()
    {
        return $this->hasMany(BookAction::class);
    }

    public function getAvailableCountAttribute()
    {
        $issued = $this->actions()->whereNull('return_date')->sum('count');
        return $this->count_of_items - $issued;
    }

    public function getIsAvailableAttribute()
    {
        return $this->available_count > 0;
    }
}
