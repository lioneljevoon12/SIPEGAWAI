<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $primaryKey = 'id_dept';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_dept', 'nama_dept', 'lokasi'];
}