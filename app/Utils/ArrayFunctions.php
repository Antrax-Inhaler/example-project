<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 19.12.2018
 */

namespace App\Utils;


class ArrayFunctions
{
    public static function removeFromBeginning (array $array, array $removeThis)
    {
        $arrayValues = array_values($array);
        $arrayKeys = array_keys($array);
        $removeThis = array_values($removeThis);

        foreach($removeThis as $i => $val) {

            if(!array_key_exists($i, $arrayValues))
                continue;

            if($arrayValues[$i] === $removeThis[$i]) {
                unset(
                    $array[ $arrayKeys[$i] ]
                );
            }
        }

        return $array;
    }
}