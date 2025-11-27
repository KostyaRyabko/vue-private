<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.show');
    }

    public function show()
    {
        return view('profile.show');
    }
}
