<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;

class MoveRentsException extends Exception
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
        $messageBag = (new MessageBag())->getMessageBag()
            ->add('failed', 'could_you_connect_manager');
        return back()->withErrors($messageBag)->withInput();
    }
}
