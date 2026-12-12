<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrian extends Model
{
    use HasFactory;

    protected $table = 'antrians';

    protected $fillable = [
        'user_id',
        'poli_id',
        'tanggal_antrean',
        'nomor_antrean',
        'status',
        'waktu_dipanggil',
        'waktu_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_antrean' => 'date',
            'nomor_antrean' => 'integer',
            'waktu_dipanggil' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIPANGGIL = 'dipanggil';

    public const STATUS_DILAYANI = 'dilayani';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DILEWATI = 'dilewati';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function getNomorTampilanAttribute(): string
    {
        return $this->poli->kode_poli.'-'.
            str_pad($this->nomor_antrean, 3, '0', STR_PAD_LEFT);
    }
}
