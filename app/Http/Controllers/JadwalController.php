<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Helpers\Helpers;
use Illuminate\Database\QueryException;

use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{


    public function getIdJadwalJam($id_lab, $hari, $jam)
    {
        try {
            $help = (new Helpers);

            $data = DB::table('tbl_m_schedule')
                ->where('id_tml', $id_lab)
                ->whereRaw("UPPER(day_tms) = UPPER(dayIndo('" . $hari . "'))")
                ->where('status_deactive_tms', 0)
                ->get();


            if (count($data) > 0) {
                foreach ($data as $value) {
                    $awal = $help->convert_Jam($value->early_hours_tms);
                    $akhir = $help->convert_Jam($value->final_hour_tms);
                    $jam = $help->convert_Jam($jam);

                    if (($awal <= $jam) and ($akhir >= $jam)) {
                        return $value;
                    }
                }
            }
            return false;
        } catch (QueryException $th) {

        }


    }


}