<?php
declare(strict_types=1);

namespace App\Helpers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * CurrentSeller
 */
class CurrentSeller
{
    protected $user = null;

    protected $crmCompanyId;

    protected $customerId;

    public function __construct()
    {
        if (Helper::isSeller()) {
            $this->user = User::wherePrimaryId(session('user')->id)->first();
            $this->customerId = session('customer_id') ?? null;
            $this->crmCompanyId = session('company_id') ?? null;
        }
    }

    /**
     * @return User|Builder|Model|object|null
     */
    public function user()
    {
        return $this->user;
    }

    /**
     * @return int|null
     */
    public function getCrmCompanyId(): ?int
    {
        return $this->crmCompanyId;
    }

    /**
     * @return int|null
     */
    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }
}
