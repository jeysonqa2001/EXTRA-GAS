<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;

class PanelCajaController extends Controller
{
    public function inicio()
    {
        return view('caja.panel');
    }
}