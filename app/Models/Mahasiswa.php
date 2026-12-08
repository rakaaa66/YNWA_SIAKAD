<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Mahasiswa extends Authenticatable
{
    use HasFactory;

    // @dbml-sync:table-property
    protected $table = 'Mahasiswa';
    // @enddbml-sync:table-property

    protected $primaryKey = 'nim';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $hidden = ['password'];

    // @dbml-sync:fillable
    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'no_hp',
        'alamat',
        'status_pembayaran',
        'id_prodi',
        'nip_dpa',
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

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dpa', 'nip_nidn');
    }

    public function kRS()
    {
        return $this->hasMany(KR::class, 'nim', 'nim');
    }

    // @enddbml-sync:relations
}
