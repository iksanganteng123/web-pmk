<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $primaryKey = 'id_bahan_baku';

    public $timestamps = false;

    protected $fillable = [
        'nama_bahan_baku',
    ];

    public function umkm(): BelongsToMany
    {
        return $this->belongsToMany(
            Umkm::class,
            'umkm_bahan_baku',
            'bahan_baku_id',
            'umkm_id',
            'id_bahan_baku',
            'id_umkm'
        );
    }
}