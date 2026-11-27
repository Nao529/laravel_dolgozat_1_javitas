<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'cover_id',
        'year'
    ];
    public function cover()
    {
        return $this->belongsTo(Cover::class);
    }
    public function authors()
    {
        return $this->hasMany(Author::class);
    }
}
