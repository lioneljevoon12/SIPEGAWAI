<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $table = 'proyek';
    protected $primaryKey = 'id_proyek';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_proyek', 'nama_proyek', 'id_dept', 'anggaran'];
}