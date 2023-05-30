<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'tbl_m_schedule';

    protected $primaryKey = 'id_tms';

    protected $fillable = [
        'id_tmu',
        'id_tml',
        'id_tmc',
        'day_tms',
        'early_hours_tms',
        'final_hour_tms',
        'start_date_tms',
        'status_deactive_tms',
        'created_by_tms',
        'created_date_tms',
        'updated_by_tms',
        'updated_date_tms',
    ];
}
