<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = "transaksis";

    protected $guarded = ["id"];

    public function transaksi() {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
