<?php

namespace App\Http\Controllers;

use App\Http\Controllers\CRM\CrmCompany;
use App\Models\CRM\Company;
use App\Models\CRM\CrmCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBag;

class OneQrController extends Controller
{
    public function index()
    {
        try {
            $oneQrSettings = Storage::disk('local')->get('oneQr.txt');
            return Redirect::to($oneQrSettings, 302);
        } catch (\Exception $exception){
            return Redirect::to('/', 302);
        }
    }

    public  function test(){


        $map = [];
        $companies = Company::all();
        $customers = CrmCustomer::all();
        foreach ($customers as $customer) {
            $company = $customer->company;
            $map[$company->id] = true;
            $company->custom_status_id = 2;
            $company->in_progress = 0;
            $company->in_customer = 1;
            $company->save();
            //print $company->name . "<BR>";
        }

        foreach ($companies as $company) {
            if(!isset($map[$company->id])) {
                $company->custom_status_id = null;
                $company->in_progress = 0;
                $company->in_customer = 0;
                $company->save();
            }

        }

    }

    public function setup(){
        $url = '';
        try { $url = Storage::disk('local')->get('oneQr.txt'); } catch (\Exception $exception){ }

        return view('layouts.oneQr', ['urlData'=>$url]);
    }

    public function save(Request $request){
        if($request->get('code') != 'jonasQR') {
            session()->flash('error-message', 'Koden är felaktig');
        } else {
            Storage::disk('local')->put('oneQr.txt', $request->get('url'));
            session()->flash('success', 'Sparat');
        }

        $url = '';
        try { $url = Storage::disk('local')->get('oneQr.txt'); } catch (\Exception $exception){ }
        return view('layouts.oneQr', ['urlData'=>$url]);
    }
}
