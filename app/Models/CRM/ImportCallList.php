<?php

namespace App\Models\CRM;

use Maatwebsite\Excel\Concerns\ToModel;

/**
 *
 */
class ImportCallList implements ToModel
{
    /**
     * @param array $row
     *
     * @return CallList|null
     */
    public function model(array $row): ?CallList
    {
        return new CallList();
    }
}

