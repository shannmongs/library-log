<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'copies_available',
    ];

    // A Book has many Borrowings
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    // Used by business rule #4 (cannot delete a book with unreturned borrowings)
    public function hasUnreturnedBorrowings(): bool
    {
        return $this->borrowings()->whereNull('returned_at')->exists();
    }
}
