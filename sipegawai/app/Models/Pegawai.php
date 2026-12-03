<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_pegawai', 'nama', 'jabatan', 'gaji', 'id_dept', 'id_atasan'];
}