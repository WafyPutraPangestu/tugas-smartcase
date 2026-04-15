<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class maintenance_profiles extends Model
{
    use HasFactory;

    // Definisikan nama tabel karena nama class tidak mengikuti standar standar baku (Singular)
    protected $table = 'maintenance_profiles';

    // Kolom-kolom yang boleh diisi secara massal (mass-assignment)
    protected $fillable = [
        'user_id',
        'level_pengalaman',
        'status_ketersediaan',
        'tanggal_bergabung',
        'tiket_aktif_saat_ini',
    ];

    // Konversi tipe data secara otomatis
    protected $casts = [
        'tanggal_bergabung' => 'date',
        'tiket_aktif_saat_ini' => 'integer',
    ];

    /**
     * Relasi ke tabel Users
     * 1 Profil Maintenance dimiliki oleh 1 User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke tabel Kategori Gangguan (Keahlian Teknisi)
     * 1 Teknisi bisa ahli di banyak kategori gangguan (Many-to-Many)
     */
    public function keahlian(): BelongsToMany
    {
        return $this->belongsToMany(
            KategoriGangguan::class,
            'kategori_keahlian_maintenance', // Nama tabel pivot
            'maintenance_profile_id',        // Foreign key model ini di tabel pivot
            'kategori_gangguan_id'           // Foreign key model target di tabel pivot
        )->withTimestamps();
    }
}
