<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerRequest extends Model
{
    use HasFactory;
    public function cleanName() {
        $names = explode(' ', $this->name);

        foreach ($names as &$name) {
            $name = ucfirst(strtolower($name));
        }

        return implode(' ', $names);


    }
}
