<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Fechas cortas en castellano para las pantallas ("Mié 2/12", "MIÉ 02 DIC").
 * Para las largas ("jueves 3 de diciembre") alcanza con translatedFormat() de Carbon.
 */
class Fecha
{
    public const DIAS = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

    public const MESES = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

    // "Mié"
    public static function dia(Carbon $fecha)
    {
        return self::DIAS[$fecha->dayOfWeek];
    }

    // "Dic"
    public static function mes(Carbon $fecha)
    {
        return self::MESES[$fecha->month - 1];
    }

    // "Mié 2/12"
    public static function corta(Carbon $fecha)
    {
        return self::dia($fecha).' '.$fecha->format('j/n');
    }

    // "jueves 3 de diciembre"
    public static function larga(Carbon $fecha)
    {
        return $fecha->translatedFormat('l j \d\e F');
    }
}
