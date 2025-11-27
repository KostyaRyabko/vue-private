<?php
declare(strict_types=1);

namespace App\Services\CRM;

use Illuminate\Http\Request;
use App\Models\CRM\ShopMessages;
use App\Services\DTO\CRM\SettingsMessagesDTO;

class SettingsService
{
    public function create(\App\Services\DTO\CRM\SettingsMessagesDTO $settingsMessage) {

        $shopMessage = ShopMessages::create([
            'name' => $settingsMessage->getMessage(),
            'sort_order' => $settingsMessage->getOrder(),
            'color' => $settingsMessage->getColor(),
            'status' => $settingsMessage->getStatus()
        ]);

        return response()->json([
            'id' => $shopMessage->id,
            'name' => $shopMessage->name,
            'color' => $shopMessage->color,
            'order' => $shopMessage->sort_order,
            'status' => $shopMessage->status
        ]);
    }

    public function delete($shopMessage) {
        if ($shopMessage->delete()) {
            return response()->json([
                'success' => true
            ]);
        }
    }

    public function update(\App\Services\DTO\CRM\SettingsMessagesDTO $settingsMessage, $shopMessage) {

        if ($shopMessage->update([
            'name' => $settingsMessage->getMessage(),
            'sort_order' => $settingsMessage->getOrder(),
            'color' => $settingsMessage->getColor(),
            'status' => $settingsMessage->getStatus()
        ])) {
            return response()->json([
                'id' => $shopMessage->id,
                'name' => $shopMessage->name,
                'color' => $shopMessage->color,
                'order' => $shopMessage->sort_order,
                'status' => $shopMessage->status
            ]);
        }
    }

    public function getActiveMessages() {
        $messagesList = ShopMessages::where('status', '=', 1)
            ->orderBy('sort_order', 'ASC')
            ->get();
        return $messagesList;
    }
}
