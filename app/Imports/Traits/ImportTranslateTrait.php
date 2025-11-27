<?php

namespace App\Imports\Traits;

use App\Models\Category;
use App\Models\Translate;

trait ImportTranslateTrait
{
    /**
     * @param $str
     * @return string
     */
    public function getParameterName($str)
    {
        $findSimbol = strpos($str, ']');

        if($findSimbol) {
            $splitName = $findSimbol ? preg_split('~]~', $str) : '';
            $parameterName = trim($splitName[1]);

            return $parameterName;
        }

        return $str;
    }
}
