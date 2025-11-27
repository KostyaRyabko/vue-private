<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Wishlist
 *
 * @property int $id
 * @property string $product_primary_id
 * @property int $user_id
 * @property string $user_type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist query()
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereProductPrimaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereUserType($value)
 * @mixin \Eloquent
 * @property int|null $wishlist_id
 * @method static \Illuminate\Database\Eloquent\Builder|Wishlist whereWishlistId($value)
 */
class Wishlist extends Model
{
    use HasFactory;

    public const USER_TYPE_SELLER = 'seller';
    public const USER_TYPE_USER = 'user';

    protected $fillable = [
        'product_primary_id',
        'user_id',
        'user_type',
        'wishlist_id',
    ];

    /**
     * @return BelongsTo
     */
    public function wishlistCategory(): BelongsTo
    {
        return $this->belongsTo(WishlistCategory::class, 'wishlist_id', 'id');
    }

    /**
     * @return string
     */
    public static function generateUserId()
    {
        if (session('user')->role && session('user')->role == config('api-service.role.seller')) {
            return 's-' . session('customer_id');
        }

        return 'u-' . session('user')->id;
    }

    /**
     * @return string
     */
    public static function getCurrentUserType(): string
    {
        return (session('user')->role && session('user')->role == config('api-service.role.seller'))
            ? self::USER_TYPE_SELLER
            : self::USER_TYPE_USER;
    }

    /**
     * @return string
     */
    public static function getCurrentUserId(): ?int
    {
        return session('user')->id;
    }
}
