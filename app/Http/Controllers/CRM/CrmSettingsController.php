<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\Status;
use App\Models\CRM\ToDoType;
use App\Models\CRM\ShopMessages;
use App\Services\CRM\SettingsService;
use Dompdf\Exception;
use Illuminate\Contracts\Foundation\Application;
use App\Services\DTO\CRM\SettingsMessagesDTO;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CrmSettingsController
 */
class CrmSettingsController extends Controller
{
    /**
     * @var array
     */
    public $viewData = [];

    private $settingsService;

    public function __construct(SettingsService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        $this->viewData['todoTypeList'] = ToDoType::all();
        $this->viewData['statusList'] = Status::whereNull('trash')
            ->where('status_in_progress', 0)
            ->where('status_in_customer', 0)
            ->get();
        $this->viewData['shopMessages'] = ShopMessages::all();
        return view('crm.settings.index', $this->viewData);
    }

    public function createShopMessage(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validateWithBag('post', [
                'message' => ['required'],
                'order' => ['required']
            ]);
            return $this->settingsService->create(SettingsMessagesDTO::setFromRequest($request));
        } catch (Exception $e) {
            return response()->json($e);
        }
    }

    public function deleteShopMessage(ShopMessages $shopMessage): JsonResponse
    {
        try {
            return $this->settingsService->delete($shopMessage);
        } catch (Exception $e) {
            return response()->json($e);
        }
    }

    public function updateShopMessage(ShopMessages $shopMessage, Request $request): JsonResponse
    {
        try {
            return $this->settingsService->update(SettingsMessagesDTO::setFromRequest($request), $shopMessage);
        } catch (Exception $e) {
            return response()->json($e);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createStatus(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if ($request->status !== null) {
                $checkNonDeleteStatuses = Status::where('name', $request->status)->where('required_status', 1)->first();
                if(empty($checkNonDeleteStatuses)){
                    $status = Status::create([
                        'name' => $request->status,
                        'color' => $request->status_color,
                        'is_custom' => 1
                    ]);
                } else {
                    return response()->json([
                        'nonDeleteStatuses' => true
                    ]);
                }
            }

            return response()->json([
                'id' => $status->id,
                'name' => $status->name,
                'color' => $status->color,
                'nonDeleteStatuses' => false,
            ]);

        }

        return response()->json('Is not ajax query');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteStatus(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if ($request->id !== null) {
                $checkNonDeleteStatuses = Status::where('id', $request->id)->where('required_status', 1)->first();
                if(empty($checkNonDeleteStatuses)){
                    Status::where('id', $request->id)->where('required_status', '!=',1)
                        ->update(['trash' => date('Y-m-d H:i:s')]);
                } else {
                    return response()->json([
                        'nonDeleteStatuses' => true
                    ]);
                }

            }

            return response()->json([
                'id' => $request->id,
                'nonDeleteStatuses' => false
            ]);
        }

        return response()->json('Is not ajax query');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function editStatus(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if ($request->id !== null) {
                $checkNonDeleteStatuses = Status::where('name', $request->status)->where('required_status', 1)->first();
                if(empty($checkNonDeleteStatuses)){
                    Status::where('id', $request->id)->update([
                        'name' => $request->status,
                        'color' => $request->status_color,
                    ]);
                } else {
                    return response()->json([
                        'nonDeleteStatuses' => true
                    ]);
                }
            }

            return response()->json([
                'id' => $request->id,
                'nonDeleteStatuses' => false
            ]);
        }

        return response()->json('Is not ajax query');
    }
}
