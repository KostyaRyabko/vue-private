<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SearchExport implements FromArray, WithTitle, WithStyles, ShouldAutoSize
{
    private $title;
    private $dataArr;

    /**
     * SearchExport constructor.
     * @param string $title
     * @param array $dataArr
     */
    public function __construct(string $title, array $dataArr)
    {
        $this->title = $title;
        $this->dataArr = $dataArr;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        $toExcel = [];
        $toExcel[] = ['Full searches', 'Count', '', 'Search words', 'Count'];
        $toExcel[] = [''];
        $searches = [];
        $words = [];

        for ($i = 0; $i < count($this->dataArr); ++$i) {
            array_multisort($this->dataArr[$i], SORT_DESC);
        }

        foreach ($this->dataArr[0] as $key => $value) {
            $searches[] = [$key, $value];
        }

        foreach ($this->dataArr[1] as $key => $value) {
            $words[] = [$key, $value];
        }

        $length = count($searches) > count($words) ? count($searches) : count($words);
        for ($i = 0; $i < $length; ++$i) {
            $toExcel[] = [
                $this->getCell($searches, $i, 0),
                $this->getCell($searches, $i, 1),
                '',
                $this->getCell($words, $i, 0),
                $this->getCell($words, $i, 1)
            ];
        }

        return $toExcel;
    }

    /**
     * @param $arr
     * @param $i
     * @param $position
     * @return string
     */
    private function getCell($arr, $i, $position)
    {
        return $arr[$i][$position] ?? '';
        return ($i < count($arr)) ? $arr[$i][$position] : "";
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->title;
    }

    /**
     * @param Worksheet $sheet
     * @return \bool[][][]
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]]
        ];
    }
}
