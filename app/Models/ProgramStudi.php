<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_prodi';

    public $timestamps = false;

    // @dbml-sync:table-property
    protected $table = 'Program_Studi';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [

    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function dosens()
    {
        return $this->hasMany(Dosen::class, 'id_prodi', 'id_prodi');
    }

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'id_prodi', 'id_prodi');
    }

    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class, 'id_prodi', 'id_prodi');
    }

    // @enddbml-sync:relations
}
