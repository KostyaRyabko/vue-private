<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\CRM\CrmCategory
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CrmCategory extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'crm_categories';

    /**
     * @var string[]
     */
    protected $fillable = [
        'parent_id',
        'name'
    ];
}
