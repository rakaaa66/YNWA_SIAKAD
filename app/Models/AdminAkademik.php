<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminAkademik extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    protected $table = 'Admin_Akademik';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'username',
		'password',
		'nama_lengkap'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations

    // @enddbml-sync:relations
}