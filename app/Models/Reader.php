<?php
// app/Models/Reader.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reader extends Model
{
    use HasFactory;

    protected $fillable = [
        'lastname',
        'firstname',
        'patronymic',
        'type_of_reader',
        'group_id',
        'can_get_books'
    ];

    protected $casts = [
        'can_get_books' => 'boolean'
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function actions()
    {
        return $this->hasMany(BookAction::class);
    }

    public function getFullNameAttribute()
    {
        return $this->lastname . ' ' . $this->firstname . ($this->patronymic ? ' ' . $this->patronymic : '');
    }

    public function activeIssuances()
    {
        return $this->actions()->whereNull('return_date');
    }

    public function getActiveBooksCountAttribute()
    {
        return $this->activeIssuances()->sum('count');
    }
}
