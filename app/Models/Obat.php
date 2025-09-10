<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Obat extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $fillable = ['nama_obat','kode_obat','id_kategori','harga','stok','exp','gambar','keterangan'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(kategori::class, 'id_kategori');
    }
}
