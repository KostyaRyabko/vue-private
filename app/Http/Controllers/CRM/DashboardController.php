<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\Company;
use App\Models\CRM\CrmCustomer;
use App\Models\CRM\CrmTodo;
use App\Models\CRM\ToDoType;
use App\Models\OrderStatistic;
use App\Models\SellerStatistic;
use App\Models\User;
use App\Services\ApiService;
use App\Services\CRM\ObjectService;
use App\Services\LiveStatisticService;
use CurrentSeller;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{

    private $startDate;

    public function __construct()
    {
        $this->startDate = now()->startOfDay();
    }

    /**
     * @return Application|Factory|View
     */
    public function index()
    {

        $seller = CurrentSeller::user();
        $initials = explode(' ', $seller->name);
        $sellerName = $initials[0];

        $stats = SellerStatistic::select('name')
            ->selectRaw('SUM(price) as price')
            ->selectRaw('SUM(tb) as tb')
            ->whereName($seller->name)
            ->where('day', '>=', $this->startDate)
            ->groupBy('name')
            ->first();

        return view('crm.dashboard.index', [
            'seller' => $seller,
            'stats' => $stats,
            'sellerName' => $sellerName
        ]);
    }

    /**
     * @param $customer_id
     * @param $object_id
     * @return Application|RedirectResponse|Redirector
     */
    public function redirectToObject($customer_id, $object_id)
    {
        session()->put('customer_id', $customer_id);
        return redirect(route(locale() . '.customer-object', $object_id));
    }

    /**
     * @param Request $request
     * @return array
     */
    public function top(Request $request): array
    {
        $topObjects = $this->getTopObjects();
        $topCompanies = $this->getTopCustomers();
        $topOrders = $this->getTopOrders();
        return [
            'topObjects' => $topObjects,
            'topCompanies' => $topCompanies,
            'topOrders' => $topOrders
        ];
    }

    /**
     * @param Request $request
     * @return array
     */
    public function topSellers(Request $request)
    {
        $service = resolve(LiveStatisticService::class, [ApiService::class]);
        $result = ($service->getSellerStats('day', (string) $this->startDate, (string) now()));
        $columns = array_column($result, 'price');
        array_multisort($columns, SORT_DESC, $result);
        foreach($result as $k => $r){
            $result[$k]['toolPrice'] = number_format($result[$k]['toolPrice'], 0, ',', ' ');
            $result[$k]['materialPrice'] = number_format($result[$k]['materialPrice'], 0, ',', ' ');
            $result[$k]['price'] = number_format($result[$k]['price'], 0, ',', ' ');
        }
        return ['sellers' => array_slice($result, 0, 5)];
    }

    public function sellerCustomers(Request $request)
    {
        /** @var User $seller */
        $seller = CurrentSeller::user();
        $customers = $seller->userCompanies()->where('in_customer', '=', 1)->get();
        $customers->load('customer');
        // TODO it might be easier
        $active = SellerStatistic::with('activeCustomerStatistics')
            ->where('name', '=', $seller->name)
            ->where('day', '>=', $this->startDate)->get();
        $activeCus = [];
        $active->map(function ($r) use (&$activeCus) {
            foreach ($r->activeCustomerStatistics as $a) {
                $activeCus[$a->customer_id] = $a->customer_id;
            }
        });
        $activeCompanies = $customers->filter(function ($e) use ($activeCus) {
            return isset($activeCus[$e->customer->primary_id]);
        });
        $inactiveCompanies = $customers->filter(function ($e) use ($activeCus) {
            return !isset($activeCus[$e->customer->primary_id]);
        });
        return [
            'active' => [
                'count' => $activeCompanies->count(),
                'companies' => $activeCompanies->map(function ($item) {
                    return [
                        'name' => $item->name,
                        'url' => route(locale() . '.get-company-id', [$item->id])
                    ];
                })->toArray()
                ],
            'inactive' => [
                'count' => $inactiveCompanies->count(),
                'companies' => $inactiveCompanies->map(function ($item) {
                    return [
                        'name' => $item->name,
                        'url' => route(locale() . '.get-company-id', [$item->id])
                    ];
                })
            ],
        ];
    }

    /**
     * @return array|array[]
     */
    public function todos(): array
    {
        $todoType = ToDoType::all();
        $result = [
            [
                'type' => [
                    'color' => "#50b1e2",
                    'id' => 0,
                    'name' => __('crm.show_all_todo'),
                ],
                'todos' => $this->todoBuilder()
                    ->orderBy('crm_todo.task_date_end')
                    ->get()
                    ->load(['sellers'])
            ]
        ];
        foreach($result[0]['todos'] as $k => $v) {
            foreach($todoType->toArray() as $v) {
                if($v['id'] === $result[0]['todos'][$k]['type_id']) {
                    $result[0]['todos'][$k]['type_name'] = $v['name'];
                    break;
                }
            }
        }
        foreach ($todoType as $type) {
            $result[] = [
                'type' => $type->toArray(),
                'todos' => $this->todoBuilder()
                    ->where('crm_todo.type_id', '=', $type->id)
                    ->orderBy('crm_todo.task_date_end')
                    ->take(10)
                    ->get()
                    ->load(['sellers'])
            ];
        }
        return $result;
    }

    private function todoBuilder(): Builder
    {
        return CrmTodo::where(function ($q) {
            $q->whereHas('sellers', function ($q) {
                $q->where('users.id', '=', CurrentSeller::user()->id);
            })->orWhere('crm_todo.author_task_id', CurrentSeller::user()->id)
            ->where(function ($q) {
                $q->whereNull('crm_todo.soft_delete');
                $q->where('crm_todo.repeat_to_date', '>', date('Y-m-d').' 00:00:00');

            });
        });
    }

    private function todoBuilderNow(): Builder
    {
        return CrmTodo::where(function ($q) {
            $q->whereHas('sellers', function ($q) {
                $q->where('users.id', '=', CurrentSeller::user()->id);
            })->orWhere('crm_todo.author_task_id', CurrentSeller::user()->id);
        })
            ->where(function ($q) {
                $q->where('crm_todo.task_date_start', '>', date('Y-m-d').' 00:00:00');
            });
    }
    /**
     * @return Builder
     */
    private function getQueryBuilder(): Builder
    {
        return OrderStatistic::whereType(OrderStatistic::TYPE_ORDER)
            ->where('created_at', '>=', $this->startDate)
            ->whereNull('deleted_at')
            ->orderByDesc('price');
    }

    /**
     * @return Collection
     */
    private function getTopObjects(): Collection
    {
        $result = $this->getQueryBuilder()
            ->select(['object_id'])
            ->selectRaw('SUM(rent_price + material_price) as price')
            ->groupBy('object_id')
            ->take(5)
            ->get();
        /** @var ObjectService $objectService */
        $objectService = resolve(ObjectService::class, [ApiService::class]);
        $objectsInfo = collect($objectService->getObjectsInfo($result->pluck('object_id')->toArray()));
        return $result->map(function ($order) use ($objectsInfo) {
            $temp = $objectsInfo->where('id', $order->object_id)->first();
            $customer = CrmCustomer::where('primary_id',$temp['customer_id'])->first();
            $sellerName = OrderStatistic::select(['seller_name'])
                    ->whereObjectId($order->object_id)
                    ->orderByDesc('id')
                    ->first()->seller_name ?? '-';
            return [
                'object_name' => $temp['name'] ?? '-',
                'seller_name' => $sellerName,
                'price' => $order->price,
                'object_id' => $order->object_id,
                'customer_id' => $temp['customer_id'] ?? null,
                'url' => route(locale() . '.go-to-object', [$temp['customer_id'], $order->object_id]),
                'customer_name' => $customer->name,
            ];
        });
    }

    /**
     * @return Collection
     */
    private function getTopCustomers(): Collection
    {
        $result = $this->getQueryBuilder()
            ->select(['customer_id'])
            ->selectRaw('SUM(rent_price + material_price) as price')
            ->groupBy('customer_id')
            ->take(5)
            ->get();
        $customers = CrmCustomer::whereIn('primary_id', $result->pluck('customer_id'))->get();
        return $result->map(function ($order) use ($customers) {
            $sellerName = OrderStatistic::select(['seller_name'])
                    ->whereCustomerId($order->customer_id)
                    ->orderByDesc('id')
                    ->first()->seller_name ?? '-';
            return [
                'customer_name' => $customers->where('primary_id', $order->customer_id)->first()->name,
                'seller_name' => $sellerName,
                'price' => $order->price,
                'customer_id' => $order->customer_id,
                'url' => route(locale() . '.get-company-id', [$order->customer_id])
            ];
        });
    }

    /**
     * @return array
     */
    private function getTopOrders(): array
    {
        $orders = $this->getQueryBuilder()
            ->select(['customer_id', 'seller_name', 'sent_at', 'primary_id'])
            ->selectRaw('rent_price + material_price as price')
            ->take(5)
            ->get();
        $customers = CrmCustomer::whereIn('primary_id', $orders->pluck('customer_id'))->get();
        $topOrders = $orders->map(function ($order) use ($customers) {
            return [
                'order_id' => $order->primary_id,
                'customer_name' => $customers->where('primary_id', $order->customer_id)->first()->name,
                'seller_name' => $order->seller_name,
                'price' => $order->price
            ];
        });

        return [
            'topOrders' => $topOrders,
            'created' => [
                'amount' => $orders->count(),
                'price' => ceil($orders->sum('price'))
            ],
            'delivered' => [
                'amount' => $orders->whereNotNull('sent_at')->count(),
                'price' => ceil($orders->whereNotNull('sent_at')->sum('price'))
            ]
        ];
    }
}
