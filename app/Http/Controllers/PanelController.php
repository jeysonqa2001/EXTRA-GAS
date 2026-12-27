<?php

namespace App\Http\Controllers;

class PanelController extends Controller
{
    public function inicio()
    {
        return view('panel.inicio');
    }
}