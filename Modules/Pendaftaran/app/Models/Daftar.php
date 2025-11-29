<?php

namespace Modules\Pendaftaran\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Daftar extends Model
{
    use HasFactory;

    protected $table = 'daftars';

    protected $fillable = [
        'nama',
        'asal_sekolah',
        'prodi_tujuan',
    ];
}
