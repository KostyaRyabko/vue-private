<?php

namespace App\Queries\DTO;

use App\Http\Requests\WishlistSearchRequest;

class WishlistSearchDto
{
    /** @var bool */
    private $all = false;

    /** @var int|null */
    private $companyId = null;

    /** @var int|null */
    private $contactPrimaryId = null;

    public function isAll(): bool
    {
        return $this->all;
    }

    public function setAll(bool $all): self
    {
        $this->all = $all;
        return $this;
    }

    public function getCompanyId(): ?int
    {
        return $this->companyId;
    }

    public function setCompanyId(?int $companyId): self
    {
        $this->companyId = $companyId;
        return $this;
    }

    public function getContactPrimaryId(): ?int
    {
        return $this->contactPrimaryId;
    }

    public function setContactPrimaryId(?int $contactPrimaryId): self
    {
        $this->contactPrimaryId = $contactPrimaryId;
        return $this;
    }

    // Creators
    public static function createFromRequest(WishlistSearchRequest $request): self
    {
        return (new self())
            ->setAll((bool)$request->get('all'))
            ->setCompanyId($request->get('company_id'))
            ->setContactPrimaryId($request->get('contact_primary_id'));
    }
}
