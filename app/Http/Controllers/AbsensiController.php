<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\Helpers;
use App\Models\Absensi;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    // public function cekIpAddreas($ip, $id_jadwal, $tanggal, $nomor_induk)
    // {
    //     try {
    //         $tanggal = $tanggal->format('Y-m-d');

    //         $data = Absensi::where('ip_addreas', $ip)
    //             ->where('jadwal_idjadwal', $id_jadwal)
    //             ->where('user_nomorinduk', $nomor_induk)
    //             ->where('waktu', 'LIKE', $tanggal . '%')->get();

    //         if (count($data) == 0) {
    //             return true;
    //         }
    //         return false;
    //     } catch (\Exception $e) {

    //     }
    // }

    public function cekSerial($serial, $id_jadwal, $tanggal, $nomor_induk)
    {
        try {
            $tanggal = $tanggal->format('Y-m-d');

            $data = DB::table('tbl_t_attedance')
                ->where('serial_number_tta', $serial)
                ->where('id_tms', $id_jadwal)
                ->where('id_tmu', $nomor_induk)
                ->whereDate('time_tta', $tanggal)
                ->get();

            if (count($data) == 0) {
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