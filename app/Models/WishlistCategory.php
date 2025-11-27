<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WishlistCategory
 *
 * @package App\Models
 * @property int                                                     $id
 * @property string                                                  $user_type
 * @property int                                                     $user_id
 * @property bool                                                    $published
 * @property bool                                                    $archived
 * @property string                                                  $name
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory whereUserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory whereWishlistName($value)
 * @mixin \Eloquent
 * @property int|null                                                $parent_id
 * @property-read \Illuminate\Database\Eloquent\Collection|Company[] $companies
 * @property-read int|null                                           $companies_count
 * @property-read \Illuminate\Database\Eloquent\Collection|Contact[] $contacts
 * @property-read int|null $contacts_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Wishlist[] $wishlists
 * @property-read int|null $wishlists_count
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory hasContacts($wishlistId = null)
 * @method static \Illuminate\Database\Eloquent\Builder|WishlistCategory whereParentId($value)
 */
class WishlistCategory extends Model
{
    public const UNPUBLISHED = 0;
    public const PUBLISHED = 1;

    public const UNARCHIVED = 0;
    public const ARCHIVED = 1;

    protected $fillable = [
        'user_type',
        'user_id',
        'name',
        'published',
        'archived',
    ];

    protected $attributes = [
        'published' => self::UNPUBLISHED,
        'archived' => self::UNARCHIVED,
    ];

    protected $table = 'wishlist_category';

    public $timestamps = false;

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'wishlist_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user()
    {
        return $this->hasOne(User::class, 'user_id');
    }

    public function contacts()
    {
        return $this->morphedByMany(Contact::class, 'userable', 'user_wishlist_categories',
            null, null, null, 'primary_id');
    }

    public function companies()
    {
        return $this->morphedByMany(Company::class, 'userable', 'user_wishlist_categories');
    }

    public function getShareLists()
    {
        if (!Helper::isSeller()) {
            $contact = Contact::wherePrimaryId(session('user')->id)->first();
            return self::whereHas('contacts', function ($q) use ($contact) {
                $q->where('user_wishlist_categories.userable_id', $contact->id);
            })->get();
        }
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return void
     */
    public function scopeHasContacts($query, $wishlistId = null)
    {
        if (Helper::isSeller()) {
            $contact = User::wherePrimaryId(session('user')->id)->first();
        } else {
            $contact = Contact::wherePrimaryId(session('user')->id)->first();
        }
        $query->whereHas('contacts', function ($q) use ($contact, $wishlistId) {
            $q->where('user_wishlist_categories.userable_id', $contact->id ?? 0);
            if (!is_null($wishlistId)) {
                $q->where('user_wishlist_categories.wishlist_category_id', $wishlistId);
            }
        });
    }

    /**
     * @return WishlistCategory|\Illuminate\Database\Eloquent\Builder
     */
    public static function filterByCurrentUser()
    {
        return self::whereUserId(Wishlist::getCurrentUserId())
            ->whereUserType(Wishlist::getCurrentUserType());
    }

    /**
     * @return int
     */
    public function getProductsCount(): int
    {
        return $this->wishlists()
            ->join('products', 'products.primary_id', '=', 'wishlists.product_primary_id')
            ->count();
    }
}
