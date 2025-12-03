<?php

namespace App\Services;

trait Helper
{
    public function dd($something)
    {
        echo '<pre>';
        print_r($something);
        echo '</pre>';
    }
}