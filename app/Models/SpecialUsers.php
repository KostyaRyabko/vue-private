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
 * @property string|null $company_name
 * @property string|null $user_name
 * @property string|null $user_phone
 * @property string|null $user_address
 * @property string|null $user_email
 * @property string|null $zip
 * @property string|null $ort
 * @property string|null $user_logo
 * @property string|null $qr_code
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers query()
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereOrt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereUserAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereUserEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereUserLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereUserName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereUserPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SpecialUsers whereZip($value)
 * @mixin \Eloquent
 */
class SpecialUsers extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'user_name',
        'user_phone',
        'user_address',
        'user_email',
        'zip',
        'ort',
        'user_logo',
        'qr_code'
    ];

    protected $table = 'special_user';

    public $timestamps = false;


}
