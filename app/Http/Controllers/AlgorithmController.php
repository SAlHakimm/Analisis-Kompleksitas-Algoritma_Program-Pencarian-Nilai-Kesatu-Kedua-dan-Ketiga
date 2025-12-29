<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlgorithmController extends Controller
{
    public function index()
    {
        return view('algorithm');
    }

    public function process(Request $request)
    {
        // parsing input
        $numbers = explode(',', $request->input('numbers'));
        $numbers = array_map('floatval', $numbers);

        /*
        |--------------------------------------------------------------------------
        | 1. ITERATIF + pengukuran waktu
        |--------------------------------------------------------------------------
        */
        $startIter = microtime(true);

        $max1 = $max2 = $max3 = -INF;

        foreach ($numbers as $value) {
            if ($value > $max1) {
                $max3 = $max2;
                $max2 = $max1;
                $max1 = $value;
            } elseif ($value > $max2 && $value != $max1) {
                $max3 = $max2;
                $max2 = $value;
            } elseif ($value > $max3 && $value != $max2) {
                $max3 = $value;
            }
        }

        $endIter = microtime(true);
        $timeIteratif = ($endIter - $startIter) * 1000; // ms



        /*
        |--------------------------------------------------------------------------
        | 2. REKURSIF + pengukuran waktu
        |--------------------------------------------------------------------------
        */
        $r1 = $r2 = $r3 = -INF;

        $startRec = microtime(true);
        $this->recursiveSearch($numbers, count($numbers) - 1, $r1, $r2, $r3);
        $endRec = microtime(true);

        $timeRekursif = ($endRec - $startRec) * 1000; 



        /*
        |--------------------------------------------------------------------------
        | Return ke view
        |--------------------------------------------------------------------------
        */
        return view('algorithm', [
            'numbers' => $numbers,
            'iteratif' => [$max1, $max2, $max3],
            'rekursif' => [$r1, $r2, $r3],
            'timeIter' => $timeIteratif,
            'timeRec' => $timeRekursif,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Fungsi rekursif
    |--------------------------------------------------------------------------
    */
    private function recursiveSearch($arr, $i, &$max1, &$max2, &$max3)
    {
        if ($i < 0) return;

        $value = $arr[$i];

        if ($value > $max1) {
            $max3 = $max2;
            $max2 = $max1;
            $max1 = $value;
        } elseif ($value > $max2 && $value != $max1) {
            $max3 = $max2;
            $max2 = $value;
        } elseif ($value > $max3 && $value != $max2) {
            $max3 = $value;
        }

        return $this->recursiveSearch($arr, $i - 1, $max1, $max2, $max3);
    }
}
