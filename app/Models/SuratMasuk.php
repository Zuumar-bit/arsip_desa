<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $guarded = [];

    public function kategori() {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }
    public function disposisis() {
        return $this->hasMany(Disposisi::class);
    }
}
