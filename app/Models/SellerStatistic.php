<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\SellerStatisticCollection
 *
 * @property int $id
 * @property string $name
 * @property string $price
 * @property string $kostnad
 * @property string $tb
 * @property string $tg
 * @property string $tool_price
 * @property string $tool_kostnad
 * @property string $tool_tb
 * @property string $tool_tg
 * @property string $material_price
 * @property string $material_kostnad
 * @property string $material_tb
 * @property string $material_tg
 * @property string $object_count
 * @property string $customers
 * @property string $activeCustomers
 * @property string $orders
 * @property string $day
 * @property string $color
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereActiveCustomers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereCustomers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereKostnad($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereMaterialKostnad($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereMaterialPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereMaterialTb($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereMaterialTg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereObjectCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereOrders($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereTb($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereTg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereToolKostnad($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereToolPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereToolTb($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereToolTg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property string $delivered_orders
 * @method static \Illuminate\Database\Eloquent\Builder|SellerStatistic whereDeliveredOrders($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ActiveCustomerStatistics[] $activeCustomerStatistics
 * @property-read int|null $active_customer_statistics_count
 */
class SellerStatistic extends Model
{
    use HasFactory;

    public $fillable = [
        'name',
        'price',
        'kostnad',
        'color',
        'tb',
        'tg',
        'tool_price',
        'tool_kostnad',
        'tool_tb',
        'tool_tg',
        'material_price',
        'material_kostnad',
        'material_tb',
        'material_tg',
        'object_count',
        'customers',
        'activeCustomers',
        'orders',
        'day',
        'delivered_orders',
    ];

    protected $casts = [
        'day' => 'datetime:Y-m-d'
    ];

    public function activeCustomerStatistics()
    {
        return $this->hasMany(ActiveCustomerStatistics::class, 'seller_statistic_id');
    }
}
