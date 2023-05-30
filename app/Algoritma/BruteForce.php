<?php

namespace Algoritma {
    class BruteForce
    {
        function PERSAMAAN_GARIS($x1, $x2, $y1, $y2): array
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

        function CekGaris($nama_array, $longtitude, $latitude): bool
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
    }
}