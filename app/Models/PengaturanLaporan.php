<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanLaporan extends Model
{
    protected $table = 'pengaturan_laporan';

    protected $primaryKey = 'id_pengaturan';

    public $timestamps = true;

    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'judul_laporan',
        'nama_instansi',
        'alamat_instansi',
        'penandatangan',
        'tampilkan_target',
    ];

    protected function casts(): array
    {
        return [
            'tampilkan_target' => 'boolean',
            'updated_at' => 'datetime',
        ];
    }
}