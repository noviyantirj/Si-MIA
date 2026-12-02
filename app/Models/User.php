<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Cek apakah user memiliki salah satu role yang diberikan. */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role ?? 'peminjam', $roles, true);
    }

    /** Hanya akun admin yang boleh mengelola alat dan transaksi peminjaman. */
    public function canManage(): bool
    {
        return $this->hasRole('admin');
    }

    /** Nama yang ditampilkan di dashboard: username untuk pengguna, name untuk admin. */
    public function displayName(): string
    {
        return $this->username ?: $this->name ?: 'Pengguna';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
