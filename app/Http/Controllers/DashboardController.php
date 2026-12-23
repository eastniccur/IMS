<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $welcome= "Welcome to my IMS system";
        return view('dashboard.index', compact('welcome'));
    }

}
