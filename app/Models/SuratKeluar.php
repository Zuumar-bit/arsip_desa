<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $guarded = [];

    public function kategori() {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }
}
