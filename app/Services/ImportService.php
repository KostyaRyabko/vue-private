<?php

namespace App\Services;

use App\Imports\ImportExcelParameterTranslation;
use App\Imports\SaveCategoriesTranslate;
use App\Models\ImportedTranslation;
use Maatwebsite\Excel\Facades\Excel;

class ImportService
{

    /**
     * @var DataSynchronizationService
     */
    private $syncService;

    public function __construct(DataSynchronizationService $syncService)
    {
        $this->syncService = $syncService;
    }

    /**
     * @param $request
     */
    public function importCategoryRecords($request)
    {
        Excel::import(
            new SaveCategoriesTranslate(
                $request->post('lang'),
                ImportedTranslation::TYPE_CATEGORY
            ),
            $request->file
        );
        $this->syncService->checkTranslations();
    }

    /**
     * @param $request
     * @return \Maatwebsite\Excel\Excel
     */
    public function importParameterRecords($request)
    {
        return Excel::import(new ImportExcelParameterTranslation($request->post('lang')), $request->file);
    }
}
