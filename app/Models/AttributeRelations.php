<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Traits\UniqueModelSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AttributeRelations extends Model
{
    use HasFactory, UniqueModelSlug;


    protected $fillable = [
        'id',
        'value_id',
        'attribute_id',
        'product_id'
    ];

    protected $table = 'product_attributes_relation';



}
