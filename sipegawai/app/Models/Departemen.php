<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $primaryKey = 'id_dept';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_dept', 'nama_dept', 'lokasi'];

    public static function semua(): array
    {
        return DB::select('SELECT id_dept, nama_dept FROM departemen ORDER BY nama_dept');
    }
}