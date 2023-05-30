<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'tbl_m_lab';

    protected $primaryKey = 'id_tml';

    protected $fillable = [
        "no_room_tml",
        "status_deactive_tml",
        "created_by_tml",
        "created_date_tml",
        "updated_by_tml",
        "updated_date_tml",
    ];
    
}
