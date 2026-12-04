<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelurahan extends Model
{
    protected $table = 'kelurahan';

    protected $primaryKey = 'id_kelurahan';

    public $timestamps = false;

    protected $fillable = [
        'nama_kelurahan',
        'target_umkm',
    ];

    public function umkm(): HasMany
    {
        return $this->hasMany(
            Umkm::class,
            'kelurahan_id',
            'id_kelurahan'
        );
    }
}