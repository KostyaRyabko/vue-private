<?php

namespace App\Exports;

use App\Services\DownloadService;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SearchMultiSheetExport implements WithMultipleSheets
{
    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        $sheetsTitle = [
            'client searches',
            'anonymous searches',
            'cot-employee searches',
            'distinct client searches',
            'distinct anonymous searches',
            'distinct cot-employee searches'
        ];

        $downloadService = new DownloadService();
        $arraySearch = $downloadService->countOfSearch();

        for ($i = 0; $i < count($sheetsTitle); ++$i) {
            $sheets[] = new SearchExport($sheetsTitle[$i], $arraySearch[$i]);
        }
        return $sheets;
    }
}
