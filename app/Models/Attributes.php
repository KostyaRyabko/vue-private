<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Traits\UniqueModelSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attributes extends Model
{
    use HasFactory, UniqueModelSlug;


    protected $fillable = [
        'id',
        'attribute_name'
    ];

    protected $table = 'attributes_list';

}
