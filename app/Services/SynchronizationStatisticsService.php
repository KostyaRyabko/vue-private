<?php

namespace App\Services;

use App\Models\OrderStatistic;
use App\Models\SellerStatistic;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class SynchronizationStatisticsService
{
    public const UNIT_INFO_FILE = 'unitInfoStats';
    public const CLEANED_INFO_FILE = 'cleanedInfoStats';

    /**
     * @var Collection
     */
    private $ordersIds;

    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * SynchronizationCategoryService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function unitInfo(): void
    {
        $unitInfo = $this->apiService->getUnitInto();
        if (is_array($unitInfo) && !empty($unitInfo)) {
            Storage::disk('public')->put(self::UNIT_INFO_FILE, serialize($unitInfo));
        }
    }

    public function cleanedInfo(): void
    {
        $cleanedInfo = $this->apiService->getCleanedInfo('day');
        $info = Storage::disk('public')->exists(self::CLEANED_INFO_FILE)
            ? unserialize(Storage::disk('public')->get(self::CLEANED_INFO_FILE))
            : [];
        if (is_array($cleanedInfo) && !empty($cleanedInfo)) {
            $info['day'] = $cleanedInfo;
            Storage::disk('public')->put(self::CLEANED_INFO_FILE, serialize($info));
        }
        $cleanedInfo = $this->apiService->getCleanedInfo('week');
        if (is_array($cleanedInfo) && !empty($cleanedInfo)) {
            $info['week'] = $cleanedInfo;
            Storage::disk('public')->put(self::CLEANED_INFO_FILE, serialize($info));
        }
        $cleanedInfo = $this->apiService->getCleanedInfo('month');
        if (is_array($cleanedInfo) && !empty($cleanedInfo)) {
            $info['month'] = $cleanedInfo;
            Storage::disk('public')->put(self::CLEANED_INFO_FILE, serialize($info));
        }
    }

    public function syncOrdersStats(): void
    {
        $orderIds = OrderStatistic::whereDeletedAt(null)->whereSentAt(null)->get(['primary_id']);
        $this->ordersIds = $orderIds;
        $orders = $this->apiService->syncOrders(now()->format('Y-m-d'), $orderIds->pluck('primary_id')->toArray());
        $this->saveOrderStats($orders);
    }

    public function updateUnfinishedOrders(): void
    {
        $orderIds = OrderStatistic::whereDeletedAt(null)->whereSentAt(null)->where('created_at', '>', date('Y-m-d H:i:s', strtotime('-3 day')))->get(['primary_id']);
        $orderIds = $orderIds->pluck('primary_id')->toArray();
        $orders = $this->apiService->syncOrdersByIds($orderIds);
        $this->saveOrderStats($orders);
    }

    public function updateOrders(): void
    {

        $listIds = OrderStatistic::whereDeletedAt(null)->whereSentAt(null)->pluck('primary_id')->toArray();
        $orders = $this->apiService->syncOrdersByIds($listIds);
        $this->saveOrderStats($orders);

        $orderIds = OrderStatistic::whereDeletedAt(null)->whereSentAt(null)->get(['primary_id']);
        $orders = $this->apiService->syncOrders(now()->format('Y-m-d'), $orderIds->pluck('primary_id')->toArray());
        $this->saveOrderStats($orders);
    }

    /**
     * @param Carbon $date
     */
    public function ordersFromDateAndNotDelivered(Carbon $date): void
    {
        $orders = $this->apiService->getOrdersFromDateAndNotDelivered($date->format('Y-m-d'));
        $this->saveOrderStats($orders);
    }

    private function saveOrderStats($orders): void
    {
        foreach ($orders as $order) {
            OrderStatistic::updateOrCreate(
                [
                    'primary_id' => $order['id']
                ],
                [
                    'type' => $order['type'],
                    'status' => $order['status'],
                    'customer_id' => $order['customer_id'],
                    'object_id' => $order['object_id'],
                    'user_id' => $order['user_id'],
                    'user_type' => $order['user_type'],
                    'seller_name' => $order['seller_name'],
                    'shipping_id' => !empty($order['shipping_id']) ? $order['shipping_id'] : null,
                    'rent_price' => $order['rent_price'],
                    'rent_amount' => $order['rent_amount'],
                    'material_price' => $order['material_price'],
                    'material_amount' => $order['material_amount'],
                    'ready_at' => !empty($order['ready_at']) ? $order['ready_at'] : null,
                    'sent_at' => !empty($order['sent_at']) ? $order['sent_at'] : null,
                    'deleted_at' => $order['deleted_at'],
                    'created_at' => $order['created_at']
                ]
            );
        }
        // remove not exist orders
        if (!empty($this->ordersIds) && is_array($orders)) {
            $orderIds = $this->ordersIds->pluck('primary_id')->toArray();
            $mainOrders = array_column($orders, 'id');
            $removeIds = array_diff($orderIds, $mainOrders);
            if (count($removeIds)) {
                OrderStatistic::whereIn('primary_id', $removeIds)->delete();
            }
        }
    }

    /**
     * @param Carbon $date
     */
    public function syncSellerStats(Carbon $date): void
    {
        while ($date->lte(now())) {
            $report = $this->apiService->getSellersReportByDay($date->format('Y-m-d'));
            foreach ($report as $r) {
                $defaultColor = null;
                if ($r['name'] == 'Jonas Magnusson') {
                    $defaultColor = '#208BC8';
                }
                $model = SellerStatistic::updateOrCreate(
                    [
                        'name' => $r['name'],
                        'day' => $date->format('Y-m-d')
                    ],
                    [
                        'name' => $r['name'],
                        'color' => $r['color'] ?? $defaultColor,
                        'price' => $r['price'],
                        'kostnad' => $r['kostnad'],
                        'tb' => $r['tb'],
                        'tg' => $r['tg'],
                        'tool_price' => $r['toolPrice'],
                        'tool_kostnad' => $r['toolKonstnad'],
                        'tool_tb' => $r['toolTB'],
                        'tool_tg' => $r['toolTG'],
                        'material_price' => $r['materialPrice'],
                        'material_kostnad' => $r['materialKonstnad'],
                        'material_tb' => $r['materialTB'],
                        'material_tg' => $r['materialTG'],
                        'object_count' => $r['objectCount'],
                        'customers' => $r['customers'],
                        'activeCustomers' => $r['activeCustomers'],
                        'orders' => $r['createdOrders'],
                        'delivered_orders' => $r['deliveredOrders']
                    ]
                );
                foreach ($r['customer_ids'] ?? [] as $id) {
                    $model->activeCustomerStatistics()->updateOrCreate(['customer_id' => $id]);
                }
            }
            $date->addDay();
        }
    }
}
