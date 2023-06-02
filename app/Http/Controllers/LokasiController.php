<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use App\Algoritma\BruteForce;

use Illuminate\Support\Facades\DB;

class LokasiController extends Controller
{
    private function PERSAMAAN_GARIS($x1, $x2, $y1, $y2): array
    {
        $cara1 = -($x1);
        $cara2 = -($y1);
        $cara3 = $x2 - $x1;
        $cara4 = $y2 - $y1;

        $cara5 = $cara4 * 1;
        $cara6 = $cara4 * $cara1;

        $cara7 = $cara3 * 1;
        $cara8 = $cara3 * $cara2;

        if ($cara6 < 0) {
            $cara6 = $cara6 * -1;
        } else {
            $cara6 = $cara6 * -1;
        }

        if ($cara7 < 0) {
            $cara7 = $cara7 * -1;
        } else {
            $cara7 = $cara7 * -1;
        }

        $Persamaan = [];
        $Persamaan[0] = sprintf("%.12f", $cara5);
        $Persamaan[1] = sprintf("%.12f", $cara7);
        $Persamaan[2] = sprintf("%.12f", $cara6 + $cara8);

        return $Persamaan;
    }

    private function CekGaris($nama_array, $longtitude, $latitude): bool
    {
        $x = $nama_array[0] * $longtitude;
        $y = $nama_array[1] * $latitude;
        $c = $x + $y;
        if ($c <= $nama_array[2]) {
            return true;
        } else {
            return false;
        }
    }

    function Hasil($longitude, $latitude)
    {
        try {
            $garis_lokasi = DB::table('tbl_m_location')
                ->where('status_deactive_tmlo', 0)
                ->where('status_deleted_tmlo', 0)->get();

            if ($garis_lokasi->count() > 0) {
                $array = [];
                $no = 0;
                foreach ($garis_lokasi as $data) {
                    $garis = $this->PERSAMAAN_GARIS($data->first_longitude_tmlo, $data->second_longitude_tmlo, $data->first_latitude_tmlo, $data->second_latitude_tmlo);
                    $cek_garis = $this->CekGaris($garis, $longitude, $latitude);
                    $array[$no++] = $cek_garis;
                }

                foreach ($array as $hasil) {
                    if ($hasil == false) {
                        return false;
                    }
                }

                return true;
            }

            return false;
        } catch (Exception $e) {

        }
    }
}