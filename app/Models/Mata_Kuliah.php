<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mata_Kuliah extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'tbl_m_course';

    protected $primaryKey = "id_tmc";

    protected $fillable=[
        'name_tmc',
        'sks_tmc',
        'semester_tmc',
        'faculty_tmc',
        'study_program_tmc',
        'status_deactive_tmc',
        'created_by_tmc',
        'created_date_tmc',
        'updated_by_tmc',
        'updated_date_tmc',
    ];
}
