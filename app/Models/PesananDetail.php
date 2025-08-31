<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananDetail extends Model
{
    protected $table = 'pesanan_detail';
    protected $fillable = [
        'pesanan_id', 'kode_produk', 'nama_produk',
        'harga_satuan', 'jumlah', 'subtotal'
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(PesananModel::class, 'pesanan_id');
    }
}
