<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Image
 *
 * @property int $id
 * @property string $product_id
 * @property string $relation_product_id
 * @property int $rate
 * @property-read \App\Models\RelationProducts $relationProducts
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts query()
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts wherePrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereUrl($value)
 * @mixin \Eloquent
 * @property int $user_add
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereRelationProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RelationProducts whereUserAdd($value)
 */

class RelationProducts extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'product_id',
        'relation_product_id',
        'rate',
        'user_add',
    ];

    public $timestamps = false;

    protected $table = 'relation_products';
}
