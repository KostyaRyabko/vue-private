<?php

namespace App\Services\DTO;

use Illuminate\Http\Request;

abstract class OrderDTO
{

    private $deliveryDate;
    private $objectId;
    private $contactId;
    private $shippingId;
    protected $items;
    private $address;
    private $zip;
    private $city;
    private $contactName;
    private $contactEmail;
    private $contactPhone;
    private $message;
    private $note;
    private $secondaryName;
    private $secondaryPhone;

    private $objectName;
    private $shippingName;
    private $defaultContactEmail;
    private $defaultContactName;
    private $shippingTime;
    private $objectNumber;

    private $special_prices;

    public function __construct(Request $request)
    {
        $this->deliveryDate = $request->post('delivery_date');
        $this->objectId = $request->post('object_id');
        $this->contactId = $request->post('contact_id');
        $this->shippingId = $request->post('shipping_id');
        $this->address = $request->post('address');
        $this->zip = $request->post('zip');
        $this->city = $request->post('city');
        $this->contactName = $request->post('contact_name');
        $this->contactEmail = $request->post('contact_email');
        $this->contactPhone = $request->post('contact_phone');
        $this->message = $request->post('message', '');
        $this->objectName = $request->post('object_name', '');
        $this->shippingName = $request->post('shipping_name', '');
        $this->defaultContactEmail = $request->post('default_contact_email', '');
        $this->defaultContactName = $request->post('default_contact_name', '');
        $this->secondaryName = $request->post('secondary_contact_name', '');
        $this->secondaryPhone = $request->post('secondary_phone', '');
        $this->shippingTime = $request->post('shipping_time');
        $this->objectNumber = $request->post('object_code');
        $this->note = $request->post('note');
        $this->special_prices = $request->post('special_prices')??null;


    }

    abstract protected function convertItems($productData = []);


    /**
     * @return array|string|null
     */
    public function getSpecialPrices()
    {
        return $this->special_prices;
    }

    /**
     * @param array|string|null $special_prices
     */
    public function setSpecialPrices($special_prices): void
    {
        $this->special_prices = $special_prices;
    }


    /**
     * @return array|string|null
     */
    public function getDeliveryDate()
    {
        return $this->deliveryDate;
    }

    /**
     * @return array|string|null
     */
    public function getObjectNumber()
    {
        return $this->objectNumber;
    }

    /**
     * @return array|string|null
     */
    public function getObjectId()
    {
        return $this->objectId;
    }

    /**
     * @return array|string|null
     */
    public function getContactId()
    {
        return $this->contactId;
    }

    /**
     * @return array|string|null
     */
    public function getShippingId()
    {
        return $this->shippingId;
    }

    /**
     * @return false|string
     */
    public function getItems()
    {
        return $this->items;
    }

    /**
     * @return array|string|null
     */
    public function getMessage()
    {
        return $this->message;
    }
    /**
     * @return array|string|null
     */
    public function getNote()
    {
        return $this->note;
    }

    /**
     * @return array|string|null
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @return array|string|null
     */
    public function getZip()
    {
        return $this->zip;
    }

    /**
     * @return array|string|null
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * @return array|string|null
     */
    public function getContactName()
    {
        return $this->contactName;
    }

    /**
     * @return array|string|null
     */
    public function getContactEmail()
    {
        return strtolower(trim($this->contactEmail));
    }

    /**
     * @return array|string|null
     */
    public function getContactPhone()
    {
        return $this->contactPhone;
    }

    /**
     * @return array|string|null
     */
    public function getShippingName()
    {
        return $this->shippingName;
    }

    /**
     * @return array|string|null
     */
    public function getObjectName()
    {
        return $this->objectName;
    }

    /**
     * @return array|string|null
     */
    public function getDefaultContactEmail()
    {
        return strtolower(trim($this->defaultContactEmail));
    }

    /**
     * @return array|string|null
     */
    public function getDefaultContactName()
    {
        return $this->defaultContactName;
    }

    /**
     * @return array|string|null
     */
    public function getSecondaryName()
    {
        return $this->secondaryName;
    }

    /**
     * @return array|string|null
     */
    public function getSecondaryPhone()
    {
        return $this->secondaryPhone;
    }

    /**
     * @return mixed
     */
    public function getShippingTime()
    {
        return $this->shippingTime;
    }

    /**
     * @param mixed $shippingTime
     */
    public function setShippingTime($shippingTime): void
    {
        $this->shippingTime = $shippingTime;
    }
}
