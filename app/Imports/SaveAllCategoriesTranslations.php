<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Translate;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SaveAllCategoriesTranslations implements ToModel, WithStartRow
{
    private $type;

    public function __construct($type)
    {
        $this->type = $type;
    }

    /**
     * @param array $row
     * @return Model|Model[]|void|null
     */
    public function model(array $row)
    {
        if (empty(trim($row[2]))) {
            return null;
        }

        $category = Category::where('slug', $row[4])->first();
        if (!$category) {
            return null;
        }

        foreach (['en' => 8, 'ru' => 9, 'pl' => 10] as $language => $index) {
            $translate = $row[$index];

            Translate::updateOrCreate(
                [
                    'translate_id' => $category->id,
                    'lang' => $language,
                    'translate_type' => Category::class
                ],
                [
                    'content' => $translate
                ]
            );

        }
    }

    public function startRow(): int
    {
        return 2;
    }
}
