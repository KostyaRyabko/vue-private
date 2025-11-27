<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \App\Models\CRM\CompanyTagsRelation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class CompanyTags extends Model {

    public $table = 'crm_company_tags';

    protected $fillable = [
        'id',
        'tag_name',
    ];

    public static function createCompanyTag($tag)
    {
        return CompanyTags::create([
            'tag_name' => $tag,
        ]);
    }



}
