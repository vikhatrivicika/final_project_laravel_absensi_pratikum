<?php
namespace App\Helpers;

class Helpers
{
    private $Fakultas = ["Fakultas Ekonomi dan Bisnis", "Fakultas Keguruan & Ilmu Pendidikan", "Fakultas Hukum", "Fakultas Ilmu Komputer", "Fakultas Tehnik", "Fakultas Psikologi", "Fakultas Farmasi"];
    private $Prodi = ["Manajemen", "Akutansi", "Pendidikan Guru Sekolah Dasar", "Pendidikan Pancasila dan Kewarganegaraan", "Pendidikan Agama Islam", "Ilmu Hukum", "Tehnik Informatika", "Sistem Informasi", "Tehnik Industri", "Tehnik Mesin", "Psikologi", "Farmasi"];

    public function opsiFakultas()
    {
        return $this->Fakultas;
    }

    public function opsiProdi()
    {
        return $this->Prodi;
    }
    function convert_Jam($jam)
    {
        $j = date("H", strtotime($jam));
        $dj = $j * 3600;
        $menit = date("i", strtotime($jam));
        $ds = $menit * 60;

        $data = $dj + $ds;
        return $data;
    }
    function hari($hari)
    {

        switch ($hari) {
            case 'Sun':
                $hari_ini = "Minggu";
                break;

            case 'Mon':
                $hari_ini = "Senin";
                break;

            case 'Tue':
                $hari_ini = "Selasa";
                break;

            case 'Wed':
                $hari_ini = "Rabu";
                break;

            case 'Thu':
                $hari_ini = "Kamis";
                break;

            case 'Fri':
                $hari_ini = "Jumat";
                break;

            case 'Sat':
                $hari_ini = "Sabtu";
                break;

            default:
                $hari_ini = "Tidak di ketahui";
                break;
        }

        return $hari_ini;

    }
}