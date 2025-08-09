<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    
    protected $fillable = [
        'nomor_surat',
        'pengirim',
        'penerima',
        'tanggal_surat',
        'nomor_agenda',
        'tanggal_terima',
        'lampiran',
        'jenis',
        'lokasi',
        'alamat',
        'balasan_surat',
        'klasifikasi_kode',
        'keterangan',
        'responded',
    ];

    /**
     * Relasi ke model Classification
     */
    public function classification()
    {
        return $this->belongsTo(Classification::class, 'klasifikasi_kode');
    }
}
