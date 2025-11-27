<?php

namespace App\Http\Controllers\Ajax;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Http\Controllers\Controller;
use App\Http\Requests\MoveRentRequest;
use App\Models\Traits\UserLogTrait;
use App\Services\Core\PaginationService;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class MovingToolsController extends Controller
{
    use UserLogTrait;

    /**
     * @var CustomerService
     */
    private $customerService;
    /**
     * @var PaginationService
     */
    private $pagination;

    public function __construct(CustomerService $customerService, PaginationService $pagination)
    {
        $this->customerService = $customerService;
        $this->pagination = $pagination;
    }

    /**
     * @param         $id
     * @param Request $request
     *
     * @return array
     * @throws ApiTokenExpired
     */
    public function index($id, Request $request): array
    {
        $parameters = $request->all();
        $objects = $this->customerService->getObjects();
        $rentedTools = $this->customerService->getRentedTools($id);

        return [
            'rentedTools' => $this->pagination->paginate($rentedTools['possibleReturn'], $parameters),
            'object' => $rentedTools['object'],
            'objects' => $objects,
        ];
    }

    /**
     * @param                 $id
     * @param MoveRentRequest $request
     *
     * @return array
     */
    public function move($id, MoveRentRequest $request)
    {
        $data = [
            'objectId' => $id,
            'nextObjectId' => $request->post('next_object_id'),
            'date' => $request->post('date'),
            'rent' => []
        ];
        foreach ($request->post('products') as $type => $item) {
            foreach ($item as $tool) {
                if ($type === 'tools' && !empty($tool['id'])) {
                    $data['rent']['tool'][] = ['id' => $tool['id']];
                } elseif (!empty($tool['id'])) {
                    $data['rent']['loan'][] = ['id' => $tool['id'], 'amount' => $tool['amount']];
                }
            }
        }
        $answer = $this->customerService->moveRents($data);
        if (isset($answer['errors']) && count($answer['errors'])) {
            return [
                'conflicts' => __('message.failed.move_rents'),
                'items' => $answer['errors']
            ];
        }

        return [
            'from' => $answer['from'] ?? "",
            'to' => $answer['to'] ?? ""
        ];
    }
}
