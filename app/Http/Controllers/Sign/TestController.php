<?php

namespace App\Http\Controllers\Sign;

use App\Services\BankidService;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(): View
    {
        return view('sign.index');
    }

    public function devUi(): View
    {
        return view('test.ui');
    }

    public function company(): View
    {
        $companies = [
            ['id' => 1, 'name' => 'Bengtsson HB'],
            ['id' => 2, 'name' => 'Jonasson & Blomqvist HB'],
            ['id' => 3, 'name' => 'Andreasson & Hansen HB'],
            ['id' => 4, 'name' => 'Forsberg AB'],
            ['id' => 5, 'name' => 'Berg HB'],
        ];
        return view('sign.company', compact('companies'));
    }

    public function form(): View
    {
        $company = [
            'name' => 'Tool Mtc AB',
            'address' => 'c/o Develit AB, Luntmakargatan 34, 111 37 STOCKHOLM',
        ];
        return view('sign.form', compact('company'));
    }

    public function done(): View
    {
        $company = [
            'name' => 'Tool Mtc AB',
        ];
        $name = 'Alexander';
        return view('sign.done', compact('company', 'name'));
    }


}
