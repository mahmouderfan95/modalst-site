<?php
namespace App\Helper;
#getCurrency function
if (!function_exists('getCurrency')) {
    function getCurrency()
    {
        return app()->has('currency') ? app('currency') : null;
    }
}
