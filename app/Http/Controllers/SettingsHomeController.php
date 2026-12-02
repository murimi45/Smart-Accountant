<?php

namespace App\Http\Controllers;

class SettingsHomeController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function structure()
    {
        return view('settings.structure');
    }
}
