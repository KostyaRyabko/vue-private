<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\MappedCategory
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string|null $name
 * @property string $type
 * @property int|null $tool_id
 * @property int|null $tool_parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereToolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereToolParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MappedCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MappedCategory extends Model
{
    use HasFactory;
}
