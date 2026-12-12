<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_poli',
        'nama_poli',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function petugas(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'poli_petugas',
            'poli_id',
            'user_id'
        )->withTimestamps();
    }

    public function dokters(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }

    public function antrians(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }

    public function petugasPoli(): HasMany
    {
        return $this->hasMany(PoliPetugas::class);
    }

    public function antrianCounters(): HasMany
    {
        return $this->hasMany(AntrianCounter::class, 'poli_id');
    }
}
