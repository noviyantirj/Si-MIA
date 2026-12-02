<?php

namespace App\Notifications;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BorrowingStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Borrowing $borrowing,
        public string $status,
    ) {}

    /** Semua notifikasi disimpan di database agar bisa dibaca kapan saja. */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $items = $this->borrowing->itemsLabel();

        $title = match ($this->status) {
            'diajukan' => 'Pengajuan Peminjaman Baru',
            'disetujui' => 'Peminjaman Disetujui',
            'ditolak' => 'Peminjaman Ditolak',
            default => 'Status Peminjaman Diperbarui',
        };

        $message = match ($this->status) {
            'diajukan' => $this->borrowing->borrower_name.' mengajukan peminjaman: '.$items.'.',
            'disetujui' => 'Peminjaman '.$items.' telah disetujui. Silakan ambil alat sesuai ketentuan.',
            'ditolak' => 'Peminjaman '.$items.' ditolak. Silakan hubungi admin untuk informasi lebih lanjut.',
            default => 'Status peminjaman '.$items.' diperbarui.',
        };

        return [
            'title' => $title,
            'message' => $message,
            'url' => route('borrowings.index'),
            'borrowing_id' => $this->borrowing->id,
            'status' => $this->status,
        ];
    }
}
