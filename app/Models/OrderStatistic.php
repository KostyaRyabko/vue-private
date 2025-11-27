<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\OrderStatistic
 *
 * @property int $id
 * @property int $primary_id
 * @property int $type
 * @property int $status
 * @property int $shipping_id
 * @property string $rent_price
 * @property string $user_type
 * @property int $rent_amount
 * @property int $user_id
 * @property string $material_price
 * @property string $seller_name
 * @property int $material_amount
 * @property string|null $ready_at
 * @property string|null $sent_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereMaterialAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereMaterialPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic wherePrimaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereReadyAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereRentAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereRentPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereShippingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property string|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereSellerName($value)
 * @property int|null $customer_id
 * @property int|null $object_id
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderStatistic whereUserType($value)
 */
class OrderStatistic extends Model
{
    use HasFactory;

    public const TYPE_ORDER = 1;
    public const TYPE_RETURN = 2;
    public const STATUS_NEW = 0;
    public const STATUS_APPROVED = 1;
    public const STATUS_READY = 2;
    public const STATUS_TAKEN = 3;
    public const STATUS_DELIVERED = 4;
    public const STATUS_CANCELLED = 5;
    public const STATUS_RECEIVED = 6;

    public const STATUS_CLOTHES_NEW = 8;
    public const STATUS_ORDER_NOT_ENOUGH = 9;
    public const STATUS_TRANSFERS_NEW = 11;

    public const DELIVERY_SHIPPING = [2213, 2212, 2204];
    public const RETURN_SHIPPING = [2312, 2675, 2205];

    protected $fillable = [
        'primary_id',
        'customer_id',
        'object_id',
        'user_id',
        'user_type',
        'type',
        'seller_name',
        'status',
        'shipping_id',
        'rent_price',
        'rent_amount',
        'material_price',
        'material_amount',
        'ready_at',
        'sent_at',
        'deleted_at',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'sent_at' => 'datetime',
        'ready_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    public $timestamps = false;
}
