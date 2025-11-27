<?php

namespace App\Services;

use App\Http\Resources\SellerStatisticResource;
use App\Models\ActiveCustomerStatistics;
use App\Models\OrderStatistic;
use App\Models\SellerStatistic;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use App\Helpers\ShippingColor;

/**
 * Class LiveStatisticService
 * @package App\Services
 */
class LiveStatisticService
{
    /**
     * @var ApiService
     */
    private $apiService;

    private $now;

    /**
     * LiveStatisticService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @param $interval
     * @return array
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function lastOrders()
    {


        return $this->apiService->getLastOrders(session('token'));
    }

    /**
     * @return array
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function passThrough($comp, $encoded_data)
    {


        return $this->apiService->passThrough($comp, $encoded_data);
    }


    /**
     * @param $interval
     * @return array
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function income($interval)
    {
        $fromDate = now();
        if ($interval === 'month') {
            $fromDate->startOfMonth();
        } elseif ($interval === 'week') {
            $fromDate->startOf('week');
        } else {
            $fromDate->startOfDay();
        }
        return $this->apiService->income($fromDate);
    }

    /**
     * @return array
     */
    public function packed(string $interval)
    {
        $fromDate = now()->startOfDay();
        return $this->apiService->packed($interval);
    }

    /**
     * @param string $interval
     * @return array
     */
    public function createdOrders(string $interval)
    {
        $fromDate = now();
        if ($interval === 'month') {
            $fromDate->startOfMonth();
        } elseif ($interval === 'week') {
            $fromDate->startOf('week');
        } else {
            $fromDate->startOfDay();
        }

        return $this->apiService->createdAndUnclosedOrders($interval);
    }

    /**
     * @param string $interval
     * @return array
     */
    public function deliveredOrders(string $interval)
    {
        $fromDate = now();
        if ($interval === 'month') {
            $fromDate->startOfMonth();
        } elseif ($interval === 'week') {
            $fromDate->startOf('week');
        } else {
            $fromDate->startOfDay();
        }
        $delivered = $this->apiService->deliveredOrders($fromDate);
        $delivered['amountOfWeeks'] = 0;
        return $delivered;
    }

    /**
     * @param $interval
     * @return int[]|mixed
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function getCleanedToolInfo($interval)
    {
        $info = \Storage::disk('public')->get(SynchronizationStatisticsService::CLEANED_INFO_FILE);
        $info = unserialize($info);
        return $info[$interval] ?? [
            'amount' => 0,
            'min' => 0
        ];
    }

    /**
     * @param string $interval
     * @return array
     */
    public function ordersChart(string $interval)
    {
        $fromDate = now();
        if ($interval === 'month') {
            $fromDate->startOfMonth();
            if ($fromDate->isMonday()) {
                $fromDate->subDays(2);
            } elseif ($fromDate->isSunday()) {
                $fromDate->subDay();
            }
        } else {
            $fromDate->startOf('week')->subDays(2);
        }
        $result = [];
        $cloneFrom = $fromDate->clone();
        if ($interval === 'month') {
            $endWeek = $this->getEndOfWeekOrEndOfMonth(now(), true);
        } else {
            $endWeek = $this->getNowForCharts();
        }
        while ($cloneFrom->lte($endWeek)) {
            $result[$cloneFrom->format('m-d')] = [
                'created' => ['count' => 0, 'price' => 0],
                'delivered' => ['count' => 0, 'price' => 0]
            ];
            $cloneFrom->addDay();
        }
        return $this->apiService->ordersChart($fromDate);
//
    }

    private function getNowForCharts()
    {
        if (!$this->now) {
            $now = now();
            if ($now->isWeekend()) {
                $this->now = $now->startOfWeek(Carbon::FRIDAY)->endOfDay();
            } else {
                $this->now = $now;
            }
        }
        return $this->now->clone();
    }

    /**
     * @param $interval
     * @return array|mixed
     */
    public function deliveriesChart($interval)
    {
        $result = [
            'data' => [],
            'pieDiagram' => [
                'delivery' => ['count' => 0, 'price' => 0],
                'return' => ['count' => 0, 'price' => 0],
                'pickUpFromVallentuna' => ['count' => 0, 'price' => 0]
            ]
        ];

        $defaultData = [];
        foreach (ShippingColor::getShippingColorMap() as $id => $color) {
            $defaultData[$id] = ['count' => 0, 'price' => 0];
        }

        $fromDate = now();
        if ($interval === 'month') {
            $fromDate->startOfMonth();
        } else {
            $fromDate->startOf('week');
        }
        $cloneFrom = $fromDate->clone();
        if ($interval === 'month') {
            $endWeek = $this->getEndOfWeekOrEndOfMonth(now(), true);
        } else {
            $endWeek = $this->getNowForCharts();
        }
        while ($cloneFrom->lte($endWeek)) {
            $result['data'][$cloneFrom->format('m-d')] = $defaultData;
            $cloneFrom->addDay();
        }
        $orders = OrderStatistic::whereDeletedAt(null)
            ->whereIn('status', [OrderStatistic::STATUS_RECEIVED, OrderStatistic::STATUS_DELIVERED])
            ->whereNotNull('shipping_id')
            ->where('sent_at', '>', $fromDate)
            ->where('sent_at', '<', $endWeek)
            ->get();
        $shippingCollect = collect($this->getShippings());
        $shippingCollect = collect(array_merge($shippingCollect->first(), $shippingCollect->last()));

        foreach ($orders as $order) {

            if ($shippingCollect->where('id', 'm-' . $order->shipping_id)->count()) {
                $shipping = $shippingCollect->where('id', 'm-' . $order->shipping_id)->first();
                $type = $order->type == OrderStatistic::TYPE_ORDER ? 'delivery' : 'return';
                if (isset($result['data'][$order->sent_at->format('m-d')][$order->shipping_id])) {
                    $result['data'][$order->sent_at->format('m-d')][$order->shipping_id]['count']++;
                    $result['data'][$order->sent_at->format('m-d')][$order->shipping_id]['price'] += $shipping->price;
                }
                $result['pieDiagram'][$type]['count']++;
                $result['pieDiagram'][$type]['price'] += $shipping->price;
            }
        }
        return $result;
    }

    /**
     * TODO move to ApiService
     * @return mixed
     */
    private function getShippings()
    {
        return \Cache::remember(
            'shippingList',
            360,
            function () {
                return [
                    ApiService::SHIPPING_LEV => $this->apiService->getOrderShipping(
                        session('token'),
                        ApiService::SHIPPING_LEV
                    ),
                    ApiService::SHIPPING_RET => $this->apiService->getOrderShipping(
                        session('token'),
                        ApiService::SHIPPING_RET
                    )
                ];
            }
        );
    }

    /**
     * @param string $interval
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getSellerStats(string $interval, ?string $startDate, ?string $endDate): array
    {
        if ($interval === 'date') {
            $startDate = Carbon::parse($startDate)->startOfMonth();
            $endDate = Carbon::parse($endDate)->endOfMonth();
        } elseif ($interval === 'custom') {
            $startDate = Carbon::parse($startDate);
            $endDate = Carbon::parse($endDate);
        } elseif ($interval === 'weeks') {
            $startDate = Carbon::parse($startDate);
            $endDate = Carbon::parse($endDate)->endOfDay();
        } else {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
            if ($interval == 'week') {
                $startDate->startOf('week');
                if (!$startDate->isSameMonth(now())) {
                    $startDate = now()->startOfMonth();
                }
            } elseif ($interval == 'month') {
                $startDate->startOfMonth();
            }
        }
        $report = SellerStatistic::whereBetween('day', [$startDate, $endDate])->get();
        if ($interval == 'day') {
            $orders = OrderStatistic::whereDeletedAt(null)
                ->where('created_at', '>', now()->format('Y-m-d'))
                ->get();
        }
        $result = [];
        foreach ($report->groupBy('name') as $name => $seller) {

            // TODO: MEGA BAD
            if ($name == 'Admin Administratör') continue;

            $temp = (new SellerStatisticResource($this->preFillModelForResponse($seller)))->toArray(null);
            if ($interval == 'day') {
                $temp['orders_rent_price'] = $orders->where('seller_name', $name)->sum('rent_price');
                $temp['orders_material_price'] = $orders->where('seller_name', $name)->sum('material_price');
            }
            $result[] = $temp;
        }
        return $result;
    }

    private $sellersColor = [
        'Jonas Magnusson' => '#208bc8',
        'Dennis Jordell' => '#f87f02',
        'André Inglander' => '#a0ba2c',
        'Göran Mikalsen' => '#5fb3ce',
        'Stefan Söderborg' => '#009688',
        'David Sandin' => 'blue',
    ];

    /**
     * @param Collection $seller
     * @param null $startDate
     * @param null $endDate
     * @return SellerStatistic
     */
    private function preFillModelForResponse(Collection $seller, $startDate = null, $endDate = null)
    {
        $model = new SellerStatistic();
        $model->name = $seller->first()->name;
        $model->color = $seller->first()->color;
        $model->price = $seller->sum('price');
        $model->kostnad = $seller->sum('kostnad');
        $model->tb = $seller->sum('tb');
        $model->tg = $model->price ? ($model->tb / $model->price * 100) : 0;
        $model->tool_price = $seller->sum('tool_price');
        $model->tool_kostnad = $seller->sum('tool_kostnad');
        $model->tool_tb = $seller->sum('tool_tb');
        $model->tool_tg = $model->tool_price ? ($model->tool_tb / $model->tool_price * 100) : 0;
        $model->material_price = $seller->sum('material_price');
        $model->material_kostnad = $seller->sum('material_kostnad');
        $model->material_tb = $seller->sum('material_tb');
        $model->material_tg = $model->material_price ? ($model->material_tb / $model->material_price * 100) : 0;
        $model->object_count = $seller->max('object_count');
        $model->customers = $seller->max('customers');
//        $model->activeCustomers = $seller->max('activeCustomers');
        $model->activeCustomers = ActiveCustomerStatistics::whereIn('seller_statistic_id', $seller->pluck('id')->toArray())->distinct()->count('customer_id');
        $model->orders = $seller->sum('orders');
        $model->delivered_orders = $seller->sum('delivered_orders');

        $model->startWeek = $startDate;
        $model->endWeek = $endDate;
        return $model;
    }

    /**
     * @param string $interval
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getSellersChartData(string $interval, ?string $startDate = null, ?string $endDate = null): array
    {
        if ($interval === 'date') {
            $startDate = Carbon::parse($startDate)->startOfMonth();
            $endDate = Carbon::parse($endDate)->endOfMonth();
        } elseif ($interval === 'custom') {
            $startDate = Carbon::parse($startDate);
            $endDate = Carbon::parse($endDate);
        } elseif ($interval === 'weeks') {
            $startDate = Carbon::parse($startDate);
            $endDate = Carbon::parse($endDate)->endOfDay();
        } else {
            $startDate = now();
            if ($interval == 'month') {
                $startDate->startOfMonth();
            } else {
                $startDate->startOf('week');
                if (!$startDate->isSameMonth(now())) {
                    $startDate = now()->startOfMonth();
                }
            }
            $endDate = now()->endOfDay();
        }

        $mapColors = [];

        $report = SellerStatistic::whereBetween('day', [$startDate, $endDate])->get();
        $colors = User::get(['name', 'color']);

        foreach ($colors as $color) {
            if ($color->color) {
                $mapColors[trim($color->name)] = $color->color;
            }
        }

        $result = [];
        foreach ($report->groupBy('name') as $name => $reportByDays) {
            // TODO: MEGA BAD
            if ($name == 'Admin Administratör') continue;

            if ($interval === 'date' && $this->diffInMounts($startDate, $endDate->addMicro()) > 3) {
                $reportByMonth = $reportByDays->groupBy(
                    function ($item) {
                        return $item->day->format('Y-m');
                    }
                );
                $result[] = $this->collectReportByMonths($reportByMonth, $name, $mapColors[$name] ?? '');
            } elseif ($interval === 'month' || $interval === 'date' || $interval === 'weeks') {
                $reportByWeek = $reportByDays->groupBy(
                    function ($item) {
                        return $item->day->format('W');
                    }
                );
                $result[] = $this->collectReportByWeeks($reportByWeek, $name, $startDate->isSameMonth($endDate->subMicro()), $mapColors[$name] ?? '');
            } else {
                $result[] = $this->collectReportByDays($reportByDays, $name, $mapColors[$name] ?? '');
            }
        }

        // TODO need to refactoring
        $max = array_reduce($result, function ($min, $details) {
            return max($min, count($details['days']));
        }, PHP_INT_MIN);
        $maxDays = [];
        foreach ($result as $item) {
            if (count($item['days']) === $max) {
                $maxDays = $item['days'];
                break;
            }
        }
        foreach ($maxDays as $day => $item) {
            foreach ($result as &$d) {
                if (count($d['days']) !== $max) {
                    if (!isset($d['days'][$day])) {
                        $d['days'][$day] = [
                            'name' => $d['name'],
                            'color' => $d['color'] ?? '',
                            'price' => 0,
                            'kostnad' => 0,
                            'tb' => 0,
                            'tg' => 0,
                            'toolPrice' => 0,
                            'toolKonstnad' => 0,
                            'toolTB' => 0,
                            'toolTG' => 0,
                            'materialPrice' => 0,
                            'materialKonstnad' => 0,
                            'materialTB' => 0,
                            'materialTG' => 0,
                            'objectCount' => 0,
                            'customers' => 0,
                            'activeCustomers' => 0,
                            'orders' => 0,
                            'deliveredOrders' => 0,
                            'startDate' => null,
                            'endDate' => null
                        ];
                    }
                }
            }
        }
        foreach ($result as &$item) {
            ksort($item['days']);
        }
        usort($result, function ($x, $y) {
            return strcasecmp($x['name'], $y['name']);
        });
        return $result;
    }

    /**
     * @param $interval
     * @return array[]
     */
    public function getTypeOfOrders($interval)
    {
        $fromDate = now();
        if ($interval === 'month') {
            $fromDate->startOfMonth();
        } elseif ($interval === 'week') {
            $fromDate->startOf('week');
        } else {
            $fromDate->startOfDay();
        }
        $orders = OrderStatistic::whereDeletedAt(null)
            ->where('type', '=', OrderStatistic::TYPE_ORDER)
            ->where('created_at', '>=', $fromDate)
            ->get();
        return [
            'amountOrders' => [
                'admin' => $orders->where('user_type', '=', 'user')->count(),
                'client' => $orders->where('user_type', '=', 'client')->count()
            ]
        ];
    }

    /**
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return int
     */
    private function diffInMounts(Carbon $startDate, Carbon $endDate): int
    {
        $startDateUTC = Carbon::createFromFormat('Y-m-d', $startDate->format('Y-m-d'), 'UTC');
        $endDateUTC = Carbon::createFromFormat('Y-m-d', $endDate->format('Y-m-d'), 'UTC');
        return $startDateUTC->diffInMonths($endDateUTC);
    }

    /**
     * @param Collection $report
     * @param string $name
     * @return array
     */
    private function collectReportByMonths(Collection $report, string $name, string $color): array
    {
        $temp = [];
        foreach ($report as $weekNumber => $weekReport) {
            $temp['Month ' . $weekNumber] = (new SellerStatisticResource(
                $this->preFillModelForResponse($weekReport, $weekReport->min('day'), $weekReport->max('day'))
            ))->toArray(null);
        }
        ksort($temp);
        return [
            'days' => $temp,
            'name' => $name,
            'color' => $color
        ];
    }

    /**
     * @param Collection $report
     * @param string $name
     * @param false $oneMonth
     * @return array
     */
    private function collectReportByWeeks(Collection $report, string $name, $oneMonth = false, string $color): array
    {
        $temp = [];
        $weekend = [];
        foreach ($report as $weekNumber => $weekReport) {
            $hasWorkDay = $weekReport->contains(function ($day) {
                return !$day->day->isWeekend();
            });
            if ($hasWorkDay) {
                $startDate = $weekReport->min('day');
                $endDate = $this->getEndOfWeekOrEndOfMonth($weekReport->min('day'), $oneMonth);
                $temp['Week ' . $weekNumber] = (new SellerStatisticResource(
                    $this->preFillModelForResponse($weekReport, $startDate, $endDate)
                ))->toArray(null);
                if (!empty($weekend)) {
                    $this->addWeekendPrice($temp, $weekend);
                    $weekend = [];
                }
            } else {
                $weekend = (new SellerStatisticResource(
                    $this->preFillModelForResponse($weekReport)
                ))->toArray(null);
            }
        }
        if (!empty($weekend)) {
            $this->addWeekendPrice($temp, $weekend);
        }
        ksort($temp);
        return [
            'days' => $temp,
            'name' => $name,
            'color' => $color
        ];
    }

    /**
     * @param Carbon $data
     * @param $oneMonth
     * @return Carbon
     */
    private function getEndOfWeekOrEndOfMonth(Carbon $data, $oneMonth): Carbon
    {
        $friday = $data->isWeekend()
            ? $data->clone()->startOfWeek(Carbon::FRIDAY)
            : $data->clone()->endOfWeek(Carbon::FRIDAY);
        if ($oneMonth && !$friday->isSameMonth($data)) {
            return $data->endOfMonth();
        } else {
            return $data->isWeekend() ? $data->startOfWeek(Carbon::FRIDAY)->endOfDay() : $data->endOfWeek(Carbon::FRIDAY);
        }
    }

    /**
     * @param array $report
     * @param array $weekend
     */
    private function addWeekendPrice(array &$report, array $weekend): void
    {
        if (!empty($report)) {
            $key = array_key_last($report);
            $report[$key]['price'] += $weekend['price'];
            $report[$key]['kostnad'] += $weekend['kostnad'];
            $report[$key]['tb'] += $weekend['tb'];
            $report[$key]['tg'] = ($report[$key]['tg'] + $weekend['tg']) / 2;
            $report[$key]['toolPrice'] += $weekend['toolPrice'];
            $report[$key]['toolKonstnad'] += $weekend['toolKonstnad'];
            $report[$key]['toolTB'] += $weekend['toolTB'];
            $report[$key]['toolTG'] = ($report[$key]['toolTG'] + $weekend['toolTG']) / 2;
            $report[$key]['materialPrice'] += $weekend['materialPrice'];
            $report[$key]['materialKonstnad'] += $weekend['materialKonstnad'];
            $report[$key]['materialTB'] += $weekend['materialTB'];
            $report[$key]['materialTG'] = ($report[$key]['materialTG'] + $weekend['materialTG']) / 2;
        }
    }

    /**
     * @param Collection $report
     * @param string $name
     * @return array
     */
    private function collectReportByDays(Collection $report, string $name, string $color): array
    {
        $temp = [];
        foreach ($report as $rap) {
            $model = new SellerStatisticResource($rap);
            $temp[$rap->day->format('Y-m-d')] = $model->toArray(null);
        }
        ksort($temp);
        return [
            'days' => $temp,
            'name' => $name,
            'color' => $color,
        ];
    }

    /**
     * @param OrderStatistic $order
     * @return bool
     */
    private function isExpressShipping(OrderStatistic $order): bool
    {
        return $order->shipping_id === 2212 || $order->shipping_id === 2675;
    }

    /**
     * @param OrderStatistic $order
     * @return bool
     */
    private function isDirectShipping(OrderStatistic $order): bool
    {
        return $order->shipping_id === 2213 || $order->shipping_id === 2312;
    }

    /**
     * @param OrderStatistic $order
     * @return bool
     */
    private function isFriShipping(OrderStatistic $order): bool
    {
        return $order->shipping_id === 2204 || $order->shipping_id === 2205;
    }

    /**
     * @param OrderStatistic $order
     * @return bool
     */
    private function isLevStockShipping(OrderStatistic $order): bool
    {
        return $order->shipping_id === 2672;
    }

    /**
     * @param OrderStatistic $order
     * @return bool
     */
    private function isTomorrowAt7_30Shipping(OrderStatistic $order): bool
    {
        return $order->shipping_id === 2672;
    }
}
