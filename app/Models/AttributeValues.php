<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Traits\UniqueModelSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttributeValues extends Model
{
    use HasFactory, UniqueModelSlug;


    protected $fillable = [
        'id',
        'attribute_id',
        'value_name'
    ];

    protected $table = 'attributes_values';

}
