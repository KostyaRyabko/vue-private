<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Translate
 *
 * @property int $id
 * @property string $translate_type
 * @property int $translate_id
 * @property string|null $lang
 * @property string|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent $parent
 * @method static \Illuminate\Database\Eloquent\Builder|Translate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Translate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Translate query()
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereLang($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereTranslateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereTranslateType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translate whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Translate extends Model
{
    use HasFactory;

    protected $fillable = [
        'translate_id',
        'translate_type',
        'lang',
        'content'
    ];

    public function parent()
    {
        return $this->morphTo();
    }
}
