<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Umkm extends Model
{
    protected $table = 'umkm';

    protected $primaryKey = 'id_umkm';

    public $timestamps = true;

    protected $fillable = [
        'kelurahan_id',
        'nama_usaha',
        'nama_pemilik',
        'no_hp',
        'alamat',
        'nib',
        'kbli',
        'modal_usaha',
        'omzet',
        'nilai_investasi',
        'tenaga_kerja_laki',
        'tenaga_kerja_perempuan',
    ];

    protected function casts(): array
    {
        return [
            'modal_usaha' => 'decimal:2',
            'omzet' => 'decimal:2',
            'nilai_investasi' => 'decimal:2',
            'tenaga_kerja_laki' => 'integer',
            'tenaga_kerja_perempuan' => 'integer',
        ];
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(
            Kelurahan::class,
            'kelurahan_id',
            'id_kelurahan'
        );
    }

    public function pemasaran(): BelongsToMany
    {
        return $this->belongsToMany(
            Pemasaran::class,
            'umkm_pemasaran',
            'umkm_id',
            'pemasaran_id',
            'id_umkm',
            'id_pemasaran'
        );
    }

    public function bahanBaku(): BelongsToMany
    {
        return $this->belongsToMany(
            BahanBaku::class,
            'umkm_bahan_baku',
            'umkm_id',
            'bahan_baku_id',
            'id_umkm',
            'id_bahan_baku'
        );
    }
}