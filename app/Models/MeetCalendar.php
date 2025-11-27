<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MeetCalendar
 *
 * @package App\Models
 * @property int $id
 * @property string $special_user_id
 * @property string $meet_time
 * @method static \Illuminate\Database\Eloquent\Builder|MeetCalendar newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MeetCalendar newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MeetCalendar query()
 * @method static \Illuminate\Database\Eloquent\Builder|MeetCalendar whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MeetCalendar whereMeetTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MeetCalendar whereSpecialUserId($value)
 * @mixin \Eloquent
 */
class MeetCalendar extends Model
{
    use HasFactory;

    protected $fillable = [
        'special_user_id',
        'meet_time'
    ];

    protected $table = 'meet_calendar';

    public $timestamps = false;
}
