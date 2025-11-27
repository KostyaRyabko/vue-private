<?php
declare(strict_types=1);

namespace App\Traits;

/**
 * getUser
 */
// TODO delete
trait getUser
{
    /**
     * @return mixed|string
     */
    public function userName()
    {
        return session('user')->name;
    }

    /**
     * @return mixed|string
     */
    public function userId()
    {
        return session('user')->id;
    }
}
