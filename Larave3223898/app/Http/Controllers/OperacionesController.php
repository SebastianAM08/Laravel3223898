<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function sumar($a, $b){
        return $a + $b;
    }

    public function restar ($a, $b){
        return $a - $b;
    }
}
