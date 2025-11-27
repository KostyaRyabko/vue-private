<?php

namespace App\Imports;

use App\Imports\Traits\ImportTranslateTrait;
use App\Models\Parameter;
use App\Models\Translate;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class ImportExcelParameterTranslation implements ToModel
{
    use ImportTranslateTrait;
    use RemembersRowNumber;

    public $lang;

    /**
     * ImportExcelParameterTranslation constructor.
     * @param $lang
     */
    public function __construct($lang)
    {
        $this->lang = $lang;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        /**
         * Skip the first line and if the line is empty
         */
        if (empty($row[0]) || $this->getRowNumber() == 1) {
            return null;
        }

        $name = $this->getParameterName($row[0]);

        $parameter = Parameter::where('name', $name)->first();

        if (! $parameter) {
            return null;
        }

        return Translate::updateOrCreate(
            [
                'translate_id' => $parameter->id,
                'lang' => $this->lang,
                'translate_type' => Parameter::class
            ],
            [
                'content' => $row[1]
            ]
        );
    }
}
