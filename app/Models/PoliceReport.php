<?php
declare(strict_types=1);


namespace App\Models;


use Illuminate\Database\Eloquent\Model;

/**
 * Class PoliceReport
 *
 * @package App\Models
 * @property int $id
 * @property int|null $object_id
 * @property string|null $user_id
 * @property string|null $user_type
 * @property string|null $police_number
 * @property mixed|null $product_list
 * @property string|null $status
 * @property mixed|null $files
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $user_email
 * @property string|null $user_personal_number
 * @property string|null $subject
 * @property string|null $cause
 * @property string|null $what_happened
 * @property string|null $traces_of_crime
 * @property string|null $description_of_the_offender
 * @property string|null $date_from
 * @property string|null $date_now
 * @property string|null $country
 * @property string|null $witnesses_text_area
 * @property string|null $important_information_text_area
 * @property string|null $district
 * @property string|null $place_camera
 * @property int|null $witnesses
 * @property int|null $important_information
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport query()
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereCause($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereDateFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereDateNow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereDescriptionOfTheOffender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereFiles($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereImportantInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereLocationForTheCrimeScene($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport wherePlaceCamera($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport wherePoliceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereProductList($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereSomethingStolen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereStreetAdress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereTracesOfCrime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereUserEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereUserPersonalNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereUserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereVehicleOrBoat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereWhatHappened($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereWhatHappened2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereWitnesses($value)
 * @mixin \Eloquent
 * @property string|null $type_of_lock
 * @property string|null $user_phone
 * @property int|null $affected_by_the_burglary
 * @property string|null $affected_by_the_burglary_text_area
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereAffectedByTheBurglary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereAffectedByTheBurglaryTextArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereImportantInformationTextArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereTypeOfLock($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereUserPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PoliceReport whereWitnessesTextArea($value)
 */
class PoliceReport extends Model
{
    protected $fillable = [
        'object_id',
        'user_id',
        'user_type',
        'police_number',
        'product_list',
        'status',
        'subject',
        'what_happened',
        'traces_of_crime',
        'description_of_the_offender',
        'date_from',
        'date_now',
        'district',
        'place_camera',
        'witnesses',
        'important_information',
        'first_name',
        'last_name',
        'user_email',
        'user_personal_number',
        'witnesses_text_area',
        'important_information_text_area',
        'type_of_lock',
    ];

    protected $table = 'police_report';

    public $timestamps = false;
}
