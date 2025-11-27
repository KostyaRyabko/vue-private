<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Translate;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportExcelParentCategoryTranslation implements ToModel
{
    use RemembersRowNumber;

    public $lang;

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
         * skip if different file structure
         * skip if empty translate
         */
        if (empty($row[0])
            || $this->getRowNumber() == 1
            || empty($row[2])
            || $row[2] == ''
            || empty($row[4])
            || $row[4] == ''
        )
        {
            return null;
        }

        $categoryName = trim($row[2]);

        $category = Category::where('name', $categoryName)
            ->first();

        if (!$category) {
            return null;
        }

        return Translate::updateOrCreate(
            [
                'translate_id' => $category->id,
                'lang' => $this->lang,
                'translate_type' => Category::class
            ],
            [
                'content' => $row[4]
            ]
        );
    }
}
