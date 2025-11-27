<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailToSupportRequest;
use App\Services\SupportService;
use Illuminate\Http\Request;

class SupportContoller extends Controller
{

    /**
     * @var SupportService
     */
    private $supportService;

    public function __construct(SupportService $supportService)
    {
        $this->supportService = $supportService;
    }

    public function emailToSupport(EmailToSupportRequest $request)
    {
        $this->supportService->emailToSupport($request->post('message'));
        return back()->with('success', 'message.success.email_to_support');
    }
}
