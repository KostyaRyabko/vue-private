<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;

class ResetPasswordException extends Exception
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
        if ($this->getCode() === 404) {
            $messageBag = (new MessageBag())->getMessageBag()->add('email', 'login.reset_email_not_found');
            return back()->withErrors($messageBag)->withInput();
        }
        throw new Exception($this->getMessage(), $this->getCode(), $this);
    }
}
