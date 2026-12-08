<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuangKela extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_ruang';

    public $timestamps = false;

    // @dbml-sync:table-property
    protected $table = 'Ruang_Kelas';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'nama_ruang',
        'kapasitas',
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [

    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function jadwalPerkuliahans()
    {
        return $this->hasMany(JadwalPerkuliahan::class, 'id_ruang', 'id_ruang');
    }

    // @enddbml-sync:relations
}
