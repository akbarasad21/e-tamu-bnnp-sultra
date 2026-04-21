<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class data_kunjungan extends Model
{

    use HasFactory;
    protected $guarded = ['id'];
    protected $casts = [
        'nama_tamu' => 'array',
    ];

    // relasi ke tabel unit
    public function unit()
    {
        return $this->belongsTo(daftar_unit::class, 'unit_id');
    }
}
