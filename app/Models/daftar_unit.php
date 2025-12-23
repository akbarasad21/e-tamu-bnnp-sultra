<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class daftar_unit extends Model
{
    protected $guarded = ['id'];
    protected $fillable = ['nama_unit', 'nama_ketua'];

}
