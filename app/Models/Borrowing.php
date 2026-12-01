<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    /** Status alur peminjaman. */
    public const STATUSES = ['diajukan', 'disetujui', 'dipinjam', 'dikembalikan', 'ditolak'];

    protected $fillable = [
        'tool_id',
        'user_id',
        'borrower_name',
        'borrowed_at',
        'due_at',
        'returned_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /** Terlambat bila lewat tenggat dan belum dikembalikan. */
    public function isOverdue(): bool
    {
        return $this->status !== 'dikembalikan'
            && $this->status !== 'ditolak'
            && $this->due_at !== null
            && $this->due_at->isPast();
    }
}
