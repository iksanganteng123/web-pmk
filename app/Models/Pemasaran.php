<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pemasaran extends Model
{
    protected $table = 'pemasaran';

    protected $primaryKey = 'id_pemasaran';

    public $timestamps = false;

    protected $fillable = [
        'nama_pemasaran',
    ];

    public function umkm(): BelongsToMany
    {
        return $this->belongsToMany(
            Umkm::class,
            'umkm_pemasaran',
            'pemasaran_id',
            'umkm_id',
            'id_pemasaran',
            'id_umkm'
        );
    }
}