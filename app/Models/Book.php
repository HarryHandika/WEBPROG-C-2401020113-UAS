<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'copies',
    ];

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function availableCopies()
    {
        $borrowed = $this->borrows()->whereNull('returned_at')->count();
        return max(0, $this->copies - $borrowed);
    }
}
