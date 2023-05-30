<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'tbl_m_location';

    protected $primaryKey = 'id_tmlo';
    
    protected $fillable=[
        'first_longitude_tmlo',
        'first_latitude_tmlo',
        'second_longitude_tmlo',
        'second_latitude_tmlo',
        'status_deactive_tmlo',
        'status_deleted_tmlo',
        'created_by_tmlo',
        'created_date_tmlo',
        'status_deactive_tmlo',
        'updated_date_tmlo',
    ];


    public function setUpdatedAt($value)
    {
      return NULL;
    }


    public function setCreatedAt($value)
    {
      return NULL;
    }
}
