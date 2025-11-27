<?php

use Illuminate\Support\Facades\App;

/**
 * @param $collection
 * @return mixed
 */
if(!function_exists('translateRecursiveCollection')) {
    function translateRecursiveCollection($collection)
    {
        $routeName = explode('.',Route::currentRouteName());

        if (!in_array('stats',$routeName)) {
            if (App::getLocale() != 'sv') {
                $collection->each(function ($collectionItem) {
                    $collectionItem->name = optional($collectionItem->translate()->where('lang', App::getLocale())->first())->content ?
                        trim(optional($collectionItem->translate()->where('lang', App::getLocale())->first())->content):
                        $collectionItem->name;

                    $collectionItem->childrenRecursive->each(function ($value) {
                        $value->name = optional($value->translate()->where('lang', App::getLocale())->first())->content ?
                            trim(optional($value->translate()->where('lang', App::getLocale())->first())->content) :
                            $value->name;

                        $value->childrenRecursive->each(function ($value) {
                            $value->name = optional($value->translate()->where('lang', App::getLocale())->first())->content ?
                                trim(optional($value->translate()->where('lang', App::getLocale())->first())->content) :
                                $value->name;
                        });
                    });

                    $collectionItem->children->each(function ($value) {
                        $value->name = optional($value->translate()->where('lang', App::getLocale())->first())->content ?
                            trim(optional($value->translate()->where('lang', App::getLocale())->first())->content) :
                            $value->name;
                    });

                });
                return $collection;
            }
        }
        return $collection;
    }
}

/**
 * translate collection
 * @param $collection
 * @return mixed
 */
if (!function_exists('translateCollection')) {
    function translateCollection($collection)
    {
        if (App::getLocale() != 'sv') {
            $collection->each(function ($collectionItem) {
                $collectionItem->name = optional($collectionItem->translate()->where('lang', App::getLocale())->first())->content ?
                    trim(optional($collectionItem->translate()->where('lang', App::getLocale())->first())->content) :
                    $collectionItem->name;
            });
            return $collection;
        }
        return $collection;
    }
}

/**
 * sort collection by name
 */
if (!function_exists('sortCollectionByName')) {
    function sortCollectionByName($collection)
    {
        $sortedCollection = $collection->sortBy('name');
        return $sortedCollection;
    }
}

/**
 * @param $item
 * @return mixed
 */
if (!function_exists('translateItem')) {
    function translateItem($item)
    {
        $item->name = optional($item->translate()->where('lang', App::getLocale())->first())->content ?? $item->name;
        return $item;
    }
}

/**
 * Get slug for category on index page
 */
if (!function_exists('getValueByKeyFromArray')) {
    function getValueByKeyFromArray(int $id, array $arr)
    {
        return !empty($arr[$id]) ? $arr[$id] : $id;
    }
}

/**
 * Get slug for category on index page
 */
if (!function_exists('getUSerData')) {
    /**
     * @return array
     */
    function getUSerData()
    {
        if (session('user')->role && session('user')->role == config('api-service.role.seller')) {
            return [
                'user_id' => 's-' . session('customer_id'),
                'user_type' => session('user')->role
            ];
        }

        return [
            'user_id' =>'u-' . session('user')->id,
            'user_type' => session('user')->role
        ];
    }
}

if (!function_exists('getCustomerId')) {
    /**
     * @return array
     */
    function getCustomerId()
    {
        if (session('user')->role && session('user')->role !== config('api-service.role.seller')) {
            return session('user')->id;
        }
        return null;
    }
}


