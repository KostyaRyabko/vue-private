<?php

namespace App\Services\DTO\DriverOrder;

use App\Models\OrderStatistic;
use App\Helpers\NumberHelper;

class DriverOrderDTO
{
    /** @var int|string */
    private $id;

    /** @var int|string */
    private $shippingId;

    /** @var string */
    private $shippingName;

    /** @var int|string */
    private $shippingCode;

    /** @var int */
    private $priority;

    /** @var int */
    private $customerId;

    /** @var string */
    private $customerName;

    /** @var string */
    private $object;

    /** @var string */
    private $code;

    /** @var string */
    private $city;

    /** @var string */
    private $zip;

    /** @var string */
    private $address;

    /** @var null|int|string  */
    private $driverAssignId = null;

    /** @var int */
    private $shippingOrder = 0;

    /** @var string */
    private $dueDate = '';

    /** @var int */
    private $status = 0;

    /** @var int */
    private $volume = 0;

    /** @var int */
    private $weight = 0;

    /** @var bool */
    private $isFullVolume = false;

    /** @var bool */
    private $isFullWeight = false;

    /** @var object */
    private $createdAt = null;

    /** @var string */
    private $shippingTime = '';

    /** @var string */
    private $note = '';

    /** @var string */
    private $clientMessage = '';

    /** @var string */
    private $type = 1;

    /** @var int */
    private $additional_order_id = 0;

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
     * @return int|string
     */
    public function getShippingId()
    {
        return $this->shippingId;
    }

    /**
     * @param int|string $shippingId
     * @return $this
     */
    public function setShippingId($shippingId): self
    {
        $this->shippingId = $shippingId;
        return $this;
    }

    /**
     * @return string
     */
    public function getShippingName(): string
    {
        return $this->shippingName;
    }

    /**
     * @param string $shippingName
     * @return $this
     */
    public function setShippingName(string $shippingName): self
    {
        $this->shippingName = $shippingName;
        return $this;
    }

    /**
     * @return int|string
     */
    public function getShippingCode()
    {
        return $this->shippingCode;
    }

    /**
     * @param int|string $shippingCode
     * @return $this
     */
    public function setShippingCode($shippingCode): self
    {
        $this->shippingCode = $shippingCode;
        return $this;
    }

    /**
     * @return int
     */
    public function getPriority(): int
    {
        return $this->priority;
    }

    /**
     * @param int $priority
     * @return $this
     */
    public function setPriority(int $priority): self
    {
        $this->priority = $priority;
        return $this;
    }

    /**
     * @return int
     */
    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    /**
     * @param int $customerId
     * @return $this
     */
    public function setCustomerId(int $customerId): self
    {
        $this->customerId = $customerId;
        return $this;
    }

    /**
     * @return string
     */
    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    /**
     * @param string $customerName
     * @return $this
     */
    public function setCustomerName(string $customerName): self
    {
        $this->customerName = $customerName;
        return $this;
    }

    /**
     * @return string
     */
    public function getObject(): string
    {
        return $this->object;
    }

    /**
     * @param string $object
     * @return $this
     */
    public function setObject(string $object): self
    {
        $this->object = $object;
        return $this;
    }

    /**
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }

    /**
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }

    /**
     * @param string $city
     * @return $this
     */
    public function setCity(string $city): self
    {
        $this->city = $city;
        return $this;
    }

    /**
     * @return string
     */
    public function getZip(): string
    {
        return $this->zip;
    }

    /**
     * @param string $zip
     * @return $this
     */
    public function setZip(string $zip): self
    {
        $this->zip = preg_replace('/\D/', '', $zip);
        return $this;
    }

    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * @param string $address
     * @return $this
     */
    public function setAddress(string $address): self
    {
        $this->address = $address;
        return $this;
    }

    /**
     * @return int|string|null
     */
    public function getDriverAssignId()
    {
        return $this->driverAssignId;
    }

    /**
     * @param int|string|null $driverAssignId
     * @return $this
     */
    public function setDriverAssignId($driverAssignId): self
    {
        $this->driverAssignId = $driverAssignId;
        return $this;
    }

    public function getShippingOrder(): int
    {
        return $this->shippingOrder;
    }

    public function setShippingOrder(?int $shippingOrder): self
    {
        $this->shippingOrder = $shippingOrder ?? 0;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getDueDate()
    {
        return $this->dueDate;
    }

    /**
     * @param string|null $dueDate
     * @return $this
     */
    public function setDueDate($dueDate): self
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    /**
     * @return int
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param int $status
     * @return $this
     */
    public function setStatus($status): self
    {
        $this->status = $status;
        return $this;
    }

    /**
     * Volume in m3
     *
     * @return int
     */
    public function getVolume()
    {
        return $this->volume;
    }

    /**
     * Volume in m3
     *
     * @param int $volume - Volume in sm3
     * @return $this
     */
    public function setVolume($volume): self
    {
        // change sm3 to m3
        $this->volume = NumberHelper::roundNumber($volume / (1000 * 1000));
        return $this;
    }

    /**
     * Weight in kg
     *
     * @return int
     */
    public function getWeight()
    {
        return $this->weight;
    }

    /**
     * Weight in kg
     *
     * @param int $weight
     * @return $this
     */
    public function setWeight($weight): self
    {
        $this->weight = NumberHelper::roundNumber($weight);
        return $this;
    }

    /**
     * @return bool
     */
    public function getIsFullVolume()
    {
        return $this->isFullVolume;
    }

    /**
     * @param bool $isFullVolume
     * @return $this
     */
    public function setIsFullVolume($isFullVolume): self
    {
        $this->isFullVolume = $isFullVolume;
        return $this;
    }

    /**
     * @return bool
     */
    public function getIsFullWeight()
    {
        return $this->isFullWeight;
    }

    /**
     * @param bool $isFullWeight
     * @return $this
     */
    public function setIsFullWeight($isFullWeight): self
    {
        $this->isFullWeight = $isFullWeight;
        return $this;
    }

    /**
     * @return string
     */
    public function getCreatedAt()
    {
        if ($this->createdAt && !empty($this->createdAt['date'])) {
            return date('Y-m-d H:i', strtotime($this->createdAt['date']));
        }

        return '';
    }

    /**
     * @param object $createdAt
     * @return $this
     */
    public function setCreatedAt($createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getShippingTime()
    {
        return $this->shippingTime;
    }

    /**
     * @param string|null $shippingTime
     * @return $this
     */
    public function setShippingTime($shippingTime): self
    {
        $this->shippingTime = $shippingTime;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getNote()
    {
        return $this->note;
    }

    /**
     * @param string|null $note
     * @return $this
     */
    public function setNote($note): self
    {
        $this->note = $note;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getClientMessage()
    {
        return $this->clientMessage;
    }

    /**
     * @param string|null $clientMessage
     * @return $this
     */
    public function setClientMessage($clientMessage): self
    {
        $this->clientMessage = $clientMessage;
        return $this;
    }

    /**
     * @param int $type
     * @return $this
     */
    public function setType(int $type): self
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return int
     * 1 - Collected
     * 0 - Not Collected - Simple orders(TYPE_ORDER) with status STATUS_NEW or STATUS_APPROVED
     */
    public function getStatusCollected(): int
    {
        return OrderStatistic::TYPE_ORDER === $this->type && $this->status < OrderStatistic::STATUS_READY ? 0 : 1;
    }

    /**
     * @param $additional_order_id
     * @return self
     */
    public function setAdditionalOrderId($additional_order_id): self
    {
        $this->additional_order_id = $additional_order_id;
        return $this;
    }

    /**
     * @return bool
     */
    public function isRestOrder(): bool
    {
        return !!$this->additional_order_id;
    }

    // Creators
    public static function createFromApiResponse(array $data): self
    {
        return (new self())
            ->setId($data['id'])
            ->setShippingId($data['shipping_id'])
            ->setShippingName($data['shipping_name'])
            ->setShippingCode($data['shippingCode'])
            ->setPriority($data['priority'])
            ->setCustomerId($data['customer_id'])
            ->setCustomerName($data['customer'])
            ->setObject($data['object'])
            ->setCode($data['code'])
            ->setCity($data['city'])
            ->setZip($data['zip'])
            ->setAddress($data['address'])
            ->setDriverAssignId($data['driver_assign_id'])
            ->setShippingOrder($data['shipping_order'])
            ->setDueDate($data['due_date'])
            ->setStatus($data['status'])
            ->setVolume($data['volume'])
            ->setWeight($data['weight'])
            ->setIsFullVolume($data['is_full_volume'])
            ->setIsFullWeight($data['is_full_weight'])
            ->setCreatedAt($data['created_at'])
            ->setShippingTime($data['shipping_time'])
            ->setNote($data['note'])
            ->setClientMessage($data['client_message'])
            ->setType($data['type'])
            ->setAdditionalOrderId($data['additional_order_id']);
    }
}
