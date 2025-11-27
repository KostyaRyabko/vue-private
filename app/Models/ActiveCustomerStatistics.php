<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ActiveCustomerStatistics
 *
 * @property int $id
 * @property int $seller_statistic_id
 * @property int $customer_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics query()
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics whereSellerStatisticId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ActiveCustomerStatistics whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ActiveCustomerStatistics extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id'
    ];
}
