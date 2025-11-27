<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;

class LoginException extends Exception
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
     * @param $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws Exception
     */
    public function render($request)
    {
        if ($this->getCode() == 403) {
            $messageBag = (new MessageBag())->getMessageBag()->add('failed', 'Incorrect login or password!');
            return back()->withErrors($messageBag)->withInput();
        }
        throw new Exception($this->getMessage(), $this->getCode(), $this);
    }
}
