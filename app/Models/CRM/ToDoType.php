<?php

namespace App\Models\CRM;

use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;


/**
 * App\Models\CRM\ToDoType
 *
 * @property int $id
 * @property string $name
 * @property string|null $color
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType newQuery()
 * @method static \Illuminate\Database\Query\Builder|ToDoType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType query()
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ToDoType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|ToDoType withTrashed()
 * @method static \Illuminate\Database\Query\Builder|ToDoType withoutTrashed()
 * @mixin Eloquent
 */
class ToDoType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'crm_todo_types';

    protected $fillable = [
        'name',
        'color'
    ];
}
