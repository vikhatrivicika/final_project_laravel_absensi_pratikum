<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'tbl_l_log';

    protected $primaryKey = 'id_tll';
    protected $fillable=[
        'module_tll',
        'action_tll',
        'id_tmu',
        'created_by_tll',
        'created_date_tll',
    ];
}
