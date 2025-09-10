<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = ['id_pelanggan', 'id_user', 'id_obat', 'harga', 'jumlah', 'total', 'id_pembayaran', 'tanggal'];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(pelanggan::class, 'id_pelanggan');
    }
    public function user(): HasOne
    {
        return $this->HasOne(User::class, 'id', 'id_user');
    }
     public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran');
    }
    public function obat(): BelongsTo
    {
        return $this->belongsTo(obat::class, 'id_obat');
    }
}
