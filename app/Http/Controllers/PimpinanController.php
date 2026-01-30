<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PimpinanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('pimpinan.dashboard', compact('user'));
    }
}
