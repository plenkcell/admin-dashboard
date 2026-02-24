<?php

namespace App\Helpers;

class DateHelper
{
    private static $hari = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    private static $bulan = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    ];

    public static function indo($datetime)
    {
        $time = strtotime($datetime);

        $hari = self::$hari[date('l', $time)];
        $tgl = date('d', $time);
        $bln = self::$bulan[date('m', $time)];
        $thn = date('Y', $time);

        return "$hari, $tgl $bln $thn";
    }

    public static function indoShort($datetime)
    {
        $time = strtotime($datetime);

        $tgl = date('d', $time);
        $bln = self::$bulan[date('m', $time)];
        $thn = date('Y', $time);

        return "$tgl $bln $thn";
    }

    public static function dmy($datetime)
    {
        return date('d-m-Y', strtotime($datetime));
    }

    public static function ymd($datetime)
    {
        return date('Y-m-d', strtotime($datetime));
    }

    public static function time($datetime)
    {
        return date('H:i', strtotime($datetime));
    }

    public static function now()
    {
        return date('Y-m-d H:i:s');
    }
}
