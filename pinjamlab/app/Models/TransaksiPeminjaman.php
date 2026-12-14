<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPeminjaman extends Model
{
    /** @use HasFactory<\Database\Factories\TransaksiPeminjamanFactory> */
    use HasFactory;
    protected $table = 'transaksi_peminjaman';
    protected $fillable = [
        'user_id',
        'peralatan_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    public function user(): BelongsTo{
        return $this->belongsTo('users', 'user_id', 'id');
    }
    public function peralatan(): BelongsTo{
        return $this->belongsTo('peralatan', 'peralatan_id', 'id');
    }
}
