<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $primaryKey = 'kode_mk';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    // @dbml-sync:table-property
    protected $table = 'Mata_Kuliah';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'nama_mk',
        'sks',
        'semester_paket',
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

    public function jadwalPerkuliahans()
    {
        return $this->hasMany(JadwalPerkuliahan::class, 'kode_mk', 'kode_mk');
    }

    // @enddbml-sync:relations
}
