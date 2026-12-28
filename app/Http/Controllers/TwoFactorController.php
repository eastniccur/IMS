<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TwoFactorController extends Controller
{
    public function setup(Request $request)
    {
        $user = $request->user();

        return response()
            ->view('auth.two-factor-setup', compact('user'))
            ->header('Cache-Control', 'no-store, private');
    }
}
