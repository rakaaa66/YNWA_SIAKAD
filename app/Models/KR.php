<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KR extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_krs';

    public $timestamps = false;

    // @dbml-sync:table-property
    protected $table = 'KRS';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'nim',
        'id_jadwal',
        'tahun_akademik',
        'semester_tipe',
        'status_persetujuan',
        'tgl_pengajuan',
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'tgl_pengajuan' => 'datetime',
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function jadwalPerkuliahan()
    {
        return $this->belongsTo(JadwalPerkuliahan::class, 'id_jadwal', 'id_jadwal');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'id_krs', 'id_krs');
    }

    // @enddbml-sync:relations
}
