<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ImportedTranslation
 *
 * @property int $id
 * @property string $type
 * @property string $lang
 * @property string $origin
 * @property string $translate
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation query()
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereLang($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereOrigin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereTranslate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportedTranslation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ImportedTranslation extends Model
{
    use HasFactory;

    public const TYPE_CATEGORY = 'category';
    public const TYPE_PARAMETER = 'parameter';

    public $fillable = [
        'type',
        'lang',
        'origin',
        'translate'
    ];
}
