<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    protected $table = 'Nilai';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'id_krs',
		'nilai_angka',
		'nilai_huruf',
		'bobot',
		'is_locked'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'is_locked' => 'boolean'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function kR()
    {
        return $this->belongsTo(KR::class, 'id_krs', 'id_krs');
    }

    // @enddbml-sync:relations
}