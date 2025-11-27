<?php

namespace App\Http\Controllers;

use App\Exports\SearchMultiSheetExport;
use App\Services\DownloadService;
use Maatwebsite\Excel\Facades\Excel;


class SearchExcelController extends Controller
{
    /**
     * @var DownloadService
     */
    private $downloadService;

    /**
     * SearchExcelController constructor.
     * @param DownloadService $downloadService
     */
    public function __construct(
        DownloadService $downloadService
    ) {
        $this->downloadService = $downloadService;
    }

    public function index()
    {
        return view('profile.search-words');
    }

    /**
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function download()
    {
        return Excel::download(new SearchMultiSheetExport(), 'search.xlsx');
    }
}
