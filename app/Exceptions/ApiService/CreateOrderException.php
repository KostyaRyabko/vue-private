<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;

class CreateOrderException extends Exception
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
            $messageBag = (new MessageBag())->getMessageBag()->add('failed', $this->getMessage()?:'not_all_parameters_are_present');
        } elseif ($this->getCode() == 404) {
            $messageBag = (new MessageBag())->getMessageBag()
                ->add('failed', 'An object, contact, or item from the list is not found!');
        } elseif ($this->getCode() == 500) {
            $messageBag = (new MessageBag())->getMessageBag()->add('failed', $this->getMessage() ?: 'Unknown server error');
        } elseif ($this->getCode() == 403) {
            throw new ApiTokenExpired($this->getMessage(), $this->getCode(), $this);
        }
        if (!request()->ajax()) {
            return back()->withErrors($messageBag)->withInput();
        }
        throw new Exception($this->getMessage(), $this->getCode(), $this);
    }
}
