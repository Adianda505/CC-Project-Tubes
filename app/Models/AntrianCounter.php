<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AntrianCounter extends Model
{
    use HasFactory;

    protected $table = 'counter_antrians';

    protected $fillable = [
        'poli_id',
        'tanggal',
        'nomor_terakhir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nomor_terakhir' => 'integer',
        ];
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }
}
