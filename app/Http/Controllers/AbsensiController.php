<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\Helpers;
use App\Models\Absensi;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{

    public function cekSerial($serial, $id_jadwal, $tanggal, $nomor_induk)
    {
        try {
            $tanggal = $tanggal->format('Y-m-d');

            $data = DB::table('tbl_t_attedance')
                ->where('serial_number_tta', $serial)
                ->where('id_tms', $id_jadwal)
                ->whereNotIn('id_tmu', [$nomor_induk])
                ->whereDate('time_tta', $tanggal)
                ->get();


            if ($data->count() == 0) {
                return true;
            }
            return false;
        } catch (\Exception $e) {

        }
    }

    public function cekAbsen($id_jadwal, $tanggal, $nomor_induk)
    {
        try {
            $tanggal = $tanggal->format('Y-m-d');
            $data = DB::table('tbl_t_attedance')
                ->where('id_tms', $id_jadwal)
                ->where('id_tmu', $nomor_induk)
                ->whereDate('time_tta', $tanggal)
                ->get();

            if (count($data) == 0) {
                return true;
            }
            return false;
        } catch (\Exception $th) {

        }


    }
}