<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models\CRM{
/**
 * App\Models\CRM\ToDoType
 *
 * @property int $id
 * @property string $name
 * @property string|null $color
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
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
 */
	class ToDoType extends \Eloquent {}
}

