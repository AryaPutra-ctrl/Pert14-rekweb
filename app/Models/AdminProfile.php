<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminProfile extends Model
{
    protected $fillable = [
        'user_id', 'nama_lengkap', 'nim', 'prodi',
        'tempat_tgl_lahir', 'no_telp', 'kelas', 'fakultas', 'foto',
    ];

    /** Data awal (dipakai seeder & sebagai tampilan jika profil belum disimpan). */
    public const DEFAULTS = [
        'nama_lengkap'     => 'Muhammad Ibni Faozan',
        'nim'              => '251011700558',
        'prodi'            => 'Sistem Informasi',
        'tempat_tgl_lahir' => 'Brebes, 06 April 2006',
        'no_telp'          => '0895412282288',
        'kelas'            => '03SIFP009',
        'fakultas'         => 'Ilmu Komputer',
    ];

    /** URL foto profil; null jika belum ada foto. */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    /** Inisial untuk avatar jika belum ada foto. */
    public function getInisialAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->nama_lengkap)))
            ->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('') ?: 'A';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Profil milik user, atau objek (belum tersimpan) berisi data awal. */
    public static function forUser(User $user): self
    {
        return $user->adminProfile ?? new self(self::DEFAULTS);
    }
}
