<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classification extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'keterangan',
    ];

   public function letters()
    {
        return $this->hasMany(Letter::class, 'klasifikasi_kode');
    }
}
