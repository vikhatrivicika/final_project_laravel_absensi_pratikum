<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table =  'tbl_t_attedance';

    protected $primaryKey = 'id_tta';

    protected $fillable = [
        'id_tms',
        'id_tmu',
        'longitude_tta',
        'latitude_tta',
        'serial_number_tta',
        'time_tta',
        'status_deactive_tta',
        'updated_by_tta',
        'updated_date_tta',
    ];
}
