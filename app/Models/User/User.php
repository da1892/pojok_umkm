<?php

namespace App\Models\User;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public const PRIMARY_ADMIN_EMAIL = 'admin@pojokumkm.com';

    /**
     * Mengecek apakah akun ini memiliki hak akses Administrator (baik role utama admin maupun multi-role).
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin' || (bool) ($this->attributes['is_admin'] ?? false);
    }

    /**
     * Mengecek apakah akun ini adalah administrator utama bawaan sistem (admin@pojokumkm.com).
     */
    public function isPrimaryAdmin(): bool
    {
        return strtolower(trim((string) $this->email)) === self::PRIMARY_ADMIN_EMAIL;
    }

    /**
     * Administrator utama tidak menggunakan portal/pendaftaran toko UMKM.
     */
    public function canAccessUmkmPortal(): bool
    {
        return !$this->isPrimaryAdmin();
    }

    /**
     * Mengecek apakah akun ini memiliki profil toko UMKM terdaftar.
     */
    public function hasUmkmStore(): bool
    {
        return $this->relationLoaded('umkmProfile')
            ? $this->umkmProfile !== null
            : $this->umkmProfile()->exists();
    }

    public function umkmProfile()
    {
        return $this->hasOne(UmkmProfile::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function newsInformations()
    {
        return $this->hasMany(NewsInformation::class, 'author_id');
    }
}
