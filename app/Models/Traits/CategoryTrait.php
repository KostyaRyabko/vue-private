<?php

namespace App\Models\Traits;

use App\Models\Category;

/**
 * Trait CategoryTrait
 * @package App\Models\Traits
 */
trait CategoryTrait
{
    protected $routeParameters = ['slug', 'child_one', 'child_two', 'child_three', 'child_four', 'child_five'];


    public static $preloadedCategories = null;

    /**
     * Parents slugs in array
     * @return array
     */
    public function getUriParameters(): array
    {
        $parameters = $this->getRouteParameters();
        $result = [];
        $segments = $this->getSegments();

        foreach ($segments as $key => $segment) {
            $result[$parameters[$key]] = $segment;
        }
        return $result;
    }

    /**
     * Get segments uri
     * @return int[]
     */
    public function getSegments()
    {
        $segments = [$this->slug ?? $this->id];
        $parent = $this->getParent($this);
        while (!is_null($parent)) {
            $slug = $parent->slug ?? $parent->id;
            array_unshift($segments, $slug);
            $parent = $this->getParent($parent);
        }
        return $segments;
    }

    public static function getParent($category) {
        if(!self::$preloadedCategories) {
            $preload = Category::all();
            foreach ($preload as $cat) {
                self::$preloadedCategories[$cat->id] = $cat;
            }
        }
        if(isset(self::$preloadedCategories[$category->parent_id])) return self::$preloadedCategories[$category->parent_id];
        return $category->parent;

    }

    /**
     * get uri
     * @return string
     */
    public function getUriString(): string
    {
        return implode('/', $this->getSegments());
    }

    /**
     * @return string[]
     */
    public function getRouteParameters()
    {
        return $this->routeParameters;
    }
}
