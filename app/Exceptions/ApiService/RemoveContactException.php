<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;

class RemoveContactException extends Exception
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
            $messageBag = (new MessageBag())->getMessageBag()->add('remove-failed', 'Not all parameters are present!');
            return back()->withErrors($messageBag)->withInput();
        } if ($this->getCode() == 404) {
            $messageBag = (new MessageBag())->getMessageBag()
                ->add('remove-failed', 'This client has a relationship to objects!');
            return back()->withErrors($messageBag)->withInput();
        } elseif ($this->getCode() == 500) {
            $messageBag = (new MessageBag())->getMessageBag()->add('remove-failed', 'Server 500!');
            return back()->withErrors($messageBag)->withInput();
        } elseif ($this->getCode() == 403) {
            $messageBag = (new MessageBag())->getMessageBag()->add('remove-failed', 'Forbidden!!!');
            return back()->withErrors($messageBag)->withInput();
        }
        throw new Exception($this->getMessage(), $this->getCode(), $this);
    }
}
