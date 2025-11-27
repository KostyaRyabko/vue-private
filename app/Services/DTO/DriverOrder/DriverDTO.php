<?php

namespace App\Services\DTO\DriverOrder;

use App\Services\DTO\OrderDTO;
use Illuminate\Support\Collection;

class DriverDTO
{
    /** @var int|string */
    private $id;

    /** @var string */
    private $name;

    /** @var string */
    private $email;

    /** @var Collection<OrderDTO> */
    private $orders;

    /** @var string */
    private $carNumber;

    public function __construct()
    {
        $this->orders = collect();
    }

    /**
     * @return int|string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int|string $id
     * @return $this
     */
    public function setId($id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     * @return $this
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     * @return $this
     */
    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    /**
     * @return Collection|\Tightenco\Collect\Support\Collection
     */
    public function getOrders()
    {
        return $this->orders;
    }

    /**
     * @param $orders
     * @return $this
     */
    public function setOrders($orders): self
    {
        $this->orders = $orders;
        return $this;
    }

    public function getCarNumber(): string
    {
        return $this->carNumber;
    }

    public function setCarNumber(string $carNumber): self
    {
        $this->carNumber = $carNumber;
        return $this;
    }

    // Creators
    public static function createFromApiResponse(array $data): self
    {
        return (new self())
            ->setId($data['id'])
            ->setName($data['name'])
            ->setEmail($data['email'])
            ->setCarNumber($data['car']['car_number'] ?? '');
    }

    // Formatters
    public function baseDataToArray(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'email' => $this->getEmail(),
        ];
    }
}
