<?php

namespace App\Http\Controllers;

use App\Exports\TranslateExport;
use App\Http\Requests\ImportTranslationRequest;
use App\Services\ImportService;
use Maatwebsite\Excel\Facades\Excel;


class ImportTranslationController extends Controller
{
    public $importService;

    public function __construct(ImportService $importService)
    {
        $this->importService = $importService;
    }

    /**
     * @param ImportTranslationRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function importCategory(ImportTranslationRequest $request)
    {
        $this->importService->importCategoryRecords($request);

        return redirect()
            ->back()
            ->with('success', __('import.import_success'));
    }

    public function importParameter(ImportTranslationRequest $request)
    {
        $this->importService->importParameterRecords($request);

        return redirect()
            ->back()
            ->with('success', __('import.import_success'));
    }
}
