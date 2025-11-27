<?php

namespace App\Http\Controllers\Ajax\Object;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Exceptions\ApiService\CreateOrderException;
use App\Exceptions\ApiService\RemoveContactException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateObjectRequest;
use App\Http\Requests\MoveRentRequest;
use App\Http\Requests\UpdateObjectRequest;
use App\Models\CRM\Contact;
use App\Models\Traits\UserLogTrait;
use App\Services\Core\PaginationService;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use JsonException;

class ObjectsController extends Controller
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
     * @param Request $request
     *
     * @return LengthAwarePaginator
     * @throws ApiTokenExpired
     */
    public function index(Request $request): LengthAwarePaginator
    {
        $parameters = $request->all();

        $objects = $this->customerService->getObjects($parameters);

        return $this->pagination->paginate($objects, $parameters);
    }

    /**
     * @return array
     * @throws ApiTokenExpired
     */
    public function contacts(): array
    {
        return [
            'contacts' => $this->customerService->getContacts(),
            'titles' => Contact::listTitles(),
            'roles' => Contact::listUserRoles(),
        ];
    }

    /**
     * @param Request $request
     *
     * @return LengthAwarePaginator
     * @throws ApiTokenExpired
     */
    public function archivedList(Request $request): LengthAwarePaginator
    {
        $parameters = $request->all();

        $objects = $this->customerService->getArchivedObjects($parameters);

        return $this->pagination->paginate($objects, $parameters);
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     * @throws CreateOrderException
     */
    public function closeObject(int $id): JsonResponse
    {
        $result = $this->customerService->closeObject($id);

        return response()->json($result);
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     * @throws CreateOrderException
     */
    public function restoreObject(int $id): JsonResponse
    {
        $result = $this->customerService->restoreObject($id);

        return response()->json($result);
    }

    /**
     * @param CreateObjectRequest $request
     *
     * @return JsonResponse
     * @throws CreateOrderException
     * @throws RemoveContactException
     */
    public function createObject(CreateObjectRequest $request): JsonResponse
    {
        $result = $this->customerService->createObject(
            $request->post('name'),
            $request->post('address'),
            $request->post('postnummer'),
            $request->post('ort'),
            $request->post('customer_contact_id')
        );

        $secondContactIds = $request->post('second_contacts_id');
        if (!empty($secondContactIds)) {
            $result = $this->customerService->changeSecondaryContactInObject($result->id, ['add' => $secondContactIds]);
        }

        return response()->json($result);
    }

    /**
     * @param UpdateObjectRequest $request
     *
     * @return JsonResponse
     * @throws ApiTokenExpired
     * @throws RemoveContactException
     */
    public function updateObject(UpdateObjectRequest $request): JsonResponse
    {
        $objectId = $request->post('object_id');
        $objectInfo = $this->customerService->getObjectInfo($objectId)[0] ?? [];

        $result = $this->customerService->updateObjectInfo(
            $objectId,
            $request->post('customer_contact_id') ?? $objectInfo['object']['customer_contact_id'] ?? 0,
            $request->post('name') ?? $objectInfo['object']['name'] ?? '',
            $request->post('address') ?? $objectInfo['object']['address'] ?? '',
            $request->post('postnummer') ?? $objectInfo['object']['zip'] ?? '',
            $request->post('ort') ?? $objectInfo['object']['ort'] ?? ''
        );

        $secondaryContactData = [];
        if ($request->has('secondary_contact_add')
            && !empty($request->post('secondary_contact_add'))
        ) {
            $secondaryContactData['add'] = $request->post('secondary_contact_add');
        }

        if ($request->has('secondary_contact_remove')
            && !empty($request->post('secondary_contact_remove'))
        ) {
            $secondaryContactData['remove'] = $request->post('secondary_contact_remove');
        }

        if (!empty($secondaryContactData)) {
            $this->customerService->changeSecondaryContactInObject(
                $request->post('object_id'),
                $secondaryContactData
            );
        }

        return response()->json($result);
    }

    /**
     * @param                 $id
     * @param MoveRentRequest $request
     *
     * @return JsonResponse
     * @throws JsonException
     */
    public function moveObjectPost($id, MoveRentRequest $request): JsonResponse
    {
        $data = [
            'objectId' => $id,
            'nextObjectId' => $request->post('next_object_id'),
            'date' => $request->post('date'),
            'rent' => []
        ];
        foreach ($request->post('products') as $type => $item) {
            foreach ($item as $tool) {
                if ($type == 'tools') {
                    if (isset($tool['id']) && !empty($tool['id'])) {
                        $data['rent']['tool'][] = ['id' => $tool['id']];
                    }
                } else {
                    if (isset($tool['id']) && !empty($tool['id'])) {
                        $data['rent']['loan'][] = ['id' => $tool['id'], 'amount' => $tool['amount']];
                    }
                }
            }
        }
        $answer = $this->customerService->moveRents($data);
        if (isset($answer['errors']) && count($answer['errors'])) {
            throw new \RuntimeException(\json_encode($answer['errors'], JSON_THROW_ON_ERROR));
        }

        return response()->json($answer);
    }
}
