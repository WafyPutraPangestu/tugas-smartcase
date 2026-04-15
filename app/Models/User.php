<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'role',
        'email',
        'password',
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
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
    /**
     * Relasi ke Maintenance Profile (Khusus untuk role 'maintenance')
     * 1 User (Teknisi) memiliki 1 Profil Maintenance
     */
    public function maintenanceProfile()
    {
        // Sesuaikan nama class dengan nama model yang kamu buat
        return $this->hasOne(maintenance_profiles::class, 'user_id', 'id');
    }

    /**
     * Relasi ke Tiket yang sedang ditugaskan ke teknisi ini
     * 1 Teknisi bisa mengerjakan banyak tiket
     */
    public function tugasTiket()
    {
        return $this->hasMany(Ticket::class, 'maintenance_id', 'id');
    }
}
