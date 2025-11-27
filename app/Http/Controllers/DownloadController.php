<?php

namespace App\Http\Controllers;

use App\Services\DownloadService;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    /**
     * @var DownloadService
     */
    private $downloadService;

    public function __construct(DownloadService $downloadService)
    {
        $this->downloadService = $downloadService;
    }

    /**
     * @param $token
     * @param Request $request
     * @return mixed
     */
    public function download($token, Request $request)
    {
        $data = $this->downloadService->download($token);
        return \Storage::disk($data['disk'])->download($data['path'], $data['name']);
    }
}
