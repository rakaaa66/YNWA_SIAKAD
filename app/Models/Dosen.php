<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $primaryKey = 'nip_nidn';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    // @dbml-sync:table-property
    protected $table = 'Dosen';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'no_hp',
        'id_prodi',
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [

    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_prodi', 'id_prodi');
    }

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'nip_dpa', 'nip_nidn');
    }

    public function jadwalPerkuliahans()
    {
        return $this->hasMany(JadwalPerkuliahan::class, 'nip_dosen', 'nip_nidn');
    }

    // @enddbml-sync:relations
}
