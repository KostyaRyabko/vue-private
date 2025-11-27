<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IEBrowserController extends Controller
{
    public function index()
    {
        return view('layouts.IE_Error');
    }
}
