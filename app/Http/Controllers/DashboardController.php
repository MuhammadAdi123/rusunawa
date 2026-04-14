<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.dashboard');
    }

    public function penghuni()
    {
        return view('penghuni.dashboard');
    }
}
