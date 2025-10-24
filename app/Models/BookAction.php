<?php
// app/Models/BookAction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'reader_id',
        'get_date',
        'return_date',
        'count'
    ];

    protected $casts = [
        'get_date' => 'date',
        'return_date' => 'date',
        'count' => 'integer'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function reader()
    {
        return $this->belongsTo(Reader::class);
    }

    public function getIsActiveAttribute()
    {
        return is_null($this->return_date);
    }

    public function getDaysIssuedAttribute()
    {
        if ($this->return_date) {
            return $this->get_date->diffInDays($this->return_date);
        }

        return $this->get_date->diffInDays(now());
    }
}
