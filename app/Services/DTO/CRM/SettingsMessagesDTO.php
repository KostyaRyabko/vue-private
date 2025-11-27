<?php
namespace App\Services\DTO\CRM;

use Illuminate\Http\Request;

class SettingsMessagesDTO {
    private $id;

    private $message;

    private $color;

    private $order;

    private $status;

    private $messageslist;

    public function __construct()
    {
        $this->messageslist = collect();
    }

    public function getMessage() {
        return $this->message;
    }

    public function getColor() {
        return $this->color;
    }

    public function getOrder() {
        return $this->order;
    }

    public function getId() {
        return $this->id;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setId(int $id) {
        $this->id = $id;
        return $this;
    }

    public function setMessage(string $message) {
        $this->message = $message;
        return $this;
    }

    public function setColor(string $color) {
        $this->color = $color;
        return $this;
    }

    public function setOrder(int $order) {
        $this->order = $order;
        return $this;
    }

    public function setStatus(int $status) {
        $this->status = $status;
        return $this;
    }

    public static function setIdFromRequest(Request $request) {
        return (new self())
            ->setId($request->id);
    }

    public static function setFromRequest(Request $request) {
        return (new self())
            ->setMessage($request->message)
            ->setOrder($request->order)
            ->setColor($request->color)
            ->setStatus($request->status);
    }

    public function baseDataToArray(): array
    {
        return [
            'message' => $this->getMessage(),
            'order' => $this->getOrder(),
        ];
    }
}
