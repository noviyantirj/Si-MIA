<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tool extends Model
{
    use HasFactory;

    /** Kondisi alat yang diizinkan. */
    public const CONDITIONS = ['baik', 'rusak', 'perbaikan'];

    protected $fillable = [
        'name',
        'code',
        'category',
        'condition',
        'location',
        'quantity',
        'quantity_available',
        'description',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'quantity_available' => 'integer',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function borrowingItems(): HasMany
    {
        return $this->hasMany(BorrowingItem::class);
    }

    /** Alat masih bisa dipinjam bila tersedia. */
    public function isAvailable(): bool
    {
        return $this->quantity_available > 0 && $this->condition === 'baik';
    }

    public function scopeAvailable($query)
    {
        return $query->where('quantity_available', '>', 0)->where('condition', 'baik');
    }
}
