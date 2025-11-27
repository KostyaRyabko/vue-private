<?php

namespace App\Http\Controllers;

use App\Models\Traits\UserLogTrait;

class EconomyController
{
    use UserLogTrait;

    public function index()
    {
        return view('contacts.index');
    }
}
