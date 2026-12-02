<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    use HasFactory;

    /** Semua waktu ditampilkan dalam WIB, data tetap disimpan dalam UTC. */
    public const DISPLAY_TIMEZONE = 'Asia/Jakarta';

    /** Status alur peminjaman. */
    public const STATUSES = ['diajukan', 'disetujui', 'dipinjam', 'dikembalikan', 'ditolak'];

    public const STATUS_LABELS = [
        'diajukan' => 'Menunggu Persetujuan',
        'disetujui' => 'Disetujui',
        'dipinjam' => 'Dipinjam',
        'dikembalikan' => 'Dikembalikan',
        'ditolak' => 'Ditolak',
    ];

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

    public function items(): HasMany
    {
        return $this->hasMany(BorrowingItem::class);
    }

    /** Alat utama (kolom lama, dipakai untuk kompatibilitas data). */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /** Ringkasan alat, mis. "Mikroskop (2x), Stopwatch (1x)". */
    public function itemsLabel(): string
    {
        $items = $this->relationLoaded('items')
            ? $this->items
            : $this->items()->with('tool')->get();

        if ($items->isEmpty()) {
            return $this->tool?->name ?? 'Alat terhapus';
        }

        return $items
            ->map(fn (BorrowingItem $item) => ($item->tool?->name ?? 'Alat terhapus').' ('.$item->quantity.'x)')
            ->implode(', ');
    }

    /** Terlambat bila lewat akhir hari tenggat (WIB) dan belum dikembalikan. */
    public function isOverdue(): bool
    {
        return ! in_array($this->status, ['dikembalikan', 'ditolak'], true)
            && $this->due_at !== null
            && $this->due_at->copy()->timezone(self::DISPLAY_TIMEZONE)->endOfDay()->isPast();
    }

    public function borrowedAtWib(): ?CarbonInterface
    {
        return $this->borrowed_at?->copy()->timezone(self::DISPLAY_TIMEZONE);
    }

    public function dueAtWib(): ?CarbonInterface
    {
        return $this->due_at?->copy()->timezone(self::DISPLAY_TIMEZONE);
    }

    public function returnedAtWib(): ?CarbonInterface
    {
        return $this->returned_at?->copy()->timezone(self::DISPLAY_TIMEZONE);
    }

    public function createdAtWib(): ?CarbonInterface
    {
        return $this->created_at?->copy()->timezone(self::DISPLAY_TIMEZONE);
    }
}
