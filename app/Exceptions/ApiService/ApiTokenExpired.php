<?php

namespace App\Exceptions\ApiService;

use App\Helpers\Helper;
use Exception;

class ApiTokenExpired extends Exception
{
    /**
     * Report the exception.
     *
     * @return void
     */
    public function report()
    {
        //
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function render($request)
    {
        if ($this->getCode() === 403) {
            Helper::forgetSessionVars();
            return redirect('/');
        } elseif ($this->getCode() === 404) {
            abort(404);
        }
    }
}
