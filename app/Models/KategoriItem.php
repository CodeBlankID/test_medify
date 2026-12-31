<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriItem extends Model
{
    use HasFactory,SoftDeletes;

      protected $fillable = [
        'id',
        'kode_kategori_item',
        'nama_kategori_item',
    ];

    function masterItem() {
        return $this->belongsToMany(KategoriItem::class,"master_kategori_items");
    }
}
