<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatOlahraga extends Model
{
    protected $table = 'alat_olahraga';
    protected $fillable = ['nama_alat', 'kategori', 'kondisi', 'tarif'];
    public $timestamps = false;
}
