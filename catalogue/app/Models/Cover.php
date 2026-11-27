<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cover extends Model
{
    protected $fillable = [
        'description'
    ];
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
