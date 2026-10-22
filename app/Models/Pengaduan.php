<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
protected $fillable=[

'nama',

'jabatan',

'instansi',

'email',

'alamat',

'telepon',

'kategori',

'kritik',

'saran',

'signature',

'tempat_tanggal',

'status'

];
}