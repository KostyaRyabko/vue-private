<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\ToDoType;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CrmToDoTypeController
 */
class CrmToDoTypeController extends Controller
{
    /**
     * @var array
     */
    public $viewData = [];

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        $this->viewData['todoTypeList'] = ToDoType::all();
        return view('crm.settings.todoType', $this->viewData);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function create(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if ($request->name !== null) {
                $todoType = ToDoType::create([
                    'name' => $request->name,
                    'color' => $request->color
                ]);
            }

            return response()->json([
                'id' => $todoType->id,
                'name' => $todoType->name,
                'color' => $todoType->color,
            ]);

        }

        return response()->json('Is not ajax query');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function delete(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if ($request->id !== null) {
                ToDoType::where('id', $request->id)->delete();
            }

            return response()->json([
                'id' => $request->id,
            ]);
        }

        return response()->json('Is not ajax query');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function edit(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if ($request->id !== null) {
                ToDoType::where('id', $request->id)->update([
                    'name' => $request->name,
                    'color' => $request->color,
                ]);
            }

            return response()->json([
                'id' => $request->id,
            ]);
        }

        return response()->json('Is not ajax query');
    }
}
