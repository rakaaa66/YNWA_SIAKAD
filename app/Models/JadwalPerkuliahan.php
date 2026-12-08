<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPerkuliahan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_jadwal';

    public $timestamps = false;

    // @dbml-sync:table-property
    protected $table = 'Jadwal_Perkuliahan';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'kode_mk',
        'nip_dosen',
        'id_ruang',
        'tahun_akademik',
        'semester_tipe',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'jam_mulai' => 'datetime',
        'jam_selesai' => 'datetime',
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip_nidn');
    }

    public function ruangKela()
    {
        return $this->belongsTo(RuangKela::class, 'id_ruang', 'id_ruang');
    }

    public function kRS()
    {
        return $this->hasMany(KR::class, 'id_jadwal', 'id_jadwal');
    }

    // @enddbml-sync:relations
}
