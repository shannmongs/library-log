<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'borrower_name',
        'borrower_id_number',
        'borrowed_at',
        'due_date',
        'returned_at',
    ];

    protected $casts = [
        'borrowed_at' => 'date:Y-m-d',
        'due_date'    => 'date:Y-m-d',
        'returned_at' => 'date:Y-m-d',
    ];

    // borrowed_at defaults to today when it is not provided
    protected static function booted(): void
    {
        static::creating(function (Borrowing $borrowing) {
            $borrowing->borrowed_at ??= today();
        });
    }

    // A Borrowing belongs to a Book
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Used by the Borrowing Log filter: /borrowings?status=overdue
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return match ($status) {
            'borrowed' => $query->whereNull('returned_at')->whereDate('due_date', '>=', today()),
            'overdue'  => $query->whereNull('returned_at')->whereDate('due_date', '<', today()),
            'returned' => $query->whereNotNull('returned_at'),
            default    => $query,
        };
    }

    // $borrowing->status returns: 'returned', 'overdue' or 'borrowed'
    protected function status(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->returned_at !== null) {
                    return 'returned';
                }

                return $this->due_date->lt(today()) ? 'overdue' : 'borrowed';
            }
        );
    }
}
