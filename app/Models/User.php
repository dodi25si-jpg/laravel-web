<?php
namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN    = 'admin';
    public const ROLE_CUSTOMER = 'customer';

    /** Daftar role beserta label yang ditampilkan di header/sidebar. */
    public const ROLES = [
        self::ROLE_ADMIN    => 'Admin',
        self::ROLE_CUSTOMER => 'Pelanggan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    /** Nama role yang ramah dibaca, mis. "Admin" / "Pelanggan". */
    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    /**
     * URL foto profil. Jika user belum upload, pakai gambar default.
     * Path di DB (profile-photos/xxx.jpg) -> http://host/storage/profile-photos/xxx.jpg
     */
    public function photoUrl(): string
    {
        return $this->photo
            ? asset('storage/'.$this->photo)
            : asset('assets-admin/images/kantinku.png');
    }

    /**
     * Data pelanggan (tabel customers) milik user ini, dicocokkan lewat email.
     * Dibuat otomatis jika belum ada, supaya user baru bisa langsung memesan.
     */
    public function customerProfile(): Customer
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);

        return Customer::firstOrCreate(
            ['email' => $this->email],
            [
                'first_name' => $parts[0] ?: 'Pelanggan',
                'last_name'  => $parts[1] ?? '-',
            ]
        );
    }
}
