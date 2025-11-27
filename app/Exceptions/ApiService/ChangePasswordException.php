<?php

namespace App\Exceptions\ApiService;

use Exception;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;
use Throwable;

class ChangePasswordException extends Exception
{
    private $redirectAfter;

    public function __construct($message = "", $code = 0, Throwable $previous = null, bool $redirectAfter = true)
    {
        parent::__construct($message, $code, $previous);

        $this->redirectAfter = $redirectAfter;
    }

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
            if ($this->redirectAfter) {
                $messageBag = (new MessageBag())->getMessageBag()->add('old_password', 'old_password');
                return back()->withErrors($messageBag);
            } else {
                throw ValidationException::withMessages(['old_password' => 'old_password']);
            }
        }
        throw new Exception($this->getMessage(), $this->getCode(), $this);
    }
}
