<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;

class CustomerContactException extends Exception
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
        if ($this->getCode() == 400) {
            $messageBag = (new MessageBag())->getMessageBag()->add('failed_contact', 'customer.contact.errors.email');
            return back()->withErrors($messageBag)->withInput();
        }
        throw new Exception($this->getMessage(), $this->getCode(), $this);
    }
}
