<?php

namespace App\Imports;

use App\Models\ImportedTranslation;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SaveCategoriesTranslate implements ToModel, WithStartRow
{
    private $lang;
    private $type;

    public function __construct($lang, $type)
    {
        $this->lang = $lang;
        $this->type = $type;
    }

    /**
     * @param array $row
     * @return Model|Model[]|void|null
     */
    public function model(array $row)
    {
        if (empty(trim($row[0])) || empty(trim($row[1]))) {
            return null;
        }

        return ImportedTranslation::updateOrCreate(
            [
                'type' => $this->type,
                'lang' => $this->lang,
                'origin' => $row[0]
            ],
            [
                'translate' => $row[1]
            ]
        );
    }

    public function startRow(): int
    {
        return 2;
    }
}
