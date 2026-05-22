<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinanceStudent extends Model
{
    /** @use HasFactory<\Database\Factories\FinanceStudentFactory> */
    use HasFactory;

    protected $fillable = [
        'external_id',
        'nama',
        'program_studi',
        'mata_kuliah',
        'status_akademik',
        'nilai_ukt',
        'status_tagihan',
        'riwayat_pembayaran',
        'last_synced_at',
        'raw_payload',
    ];

    protected function casts(): array
    {
        return [
            'mata_kuliah' => 'array',
            'riwayat_pembayaran' => 'array',
            'raw_payload' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }
}