<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Translate;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class ImportExcelCategoryTranslation implements ToModel
{

    use RemembersRowNumber;

    public $lang;

    /**
     * ImportExcelCategoryTranslation constructor.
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
         * skip if different file structure
         */
        if (empty($row[0])
            || $this->getRowNumber() == 1
            || empty($row[3])
            || $row[3] == ''
            || empty($row[5])
            || $row[5] == ''
        )
        {
            return null;
        }

        $categoryName = trim($row[3]);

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
                'content' => $row[5]
            ]
        );

    }
}
