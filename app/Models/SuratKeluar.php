<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $fillable = [

        'nomor_surat',
        'tujuan',
        'tanggal_surat',
        'perihal',
        'file_surat',

    ];
}