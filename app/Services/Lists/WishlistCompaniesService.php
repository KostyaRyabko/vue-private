<?php

namespace App\Services\Lists;

use App\Http\Controllers\CRM\CallListController;
use App\Models\CRM\Company;
use App\Services\Traits\ListBaseParams;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Models\CRM\Status;

class WishlistCompaniesService
{
    use ListBaseParams;

    private function getDefaultSort(): string
    {
        return 'name';
    }

    protected function getDefaultOrder(): string
    {
        return 'asc';
    }

    private function getSortFields(): array
    {
        return [
            'id' => 'id',
            'name' => 'name',
        ];
    }

    /**
     * @param array $params
     *
     * @return LengthAwarePaginator|Collection
     */
    public function list(array $params = [])
    {
        $params = $this->validateListParams($params);

        $search = $params['search'] ?? null;

        $query = $this->getQuery($search);
        $query->orderBy($params['sort'], $params['order']);

        return $this->getResult($query, $params['limit']);
    }

    /**
     * @param array $params
     * @return array
     */
    public function getIds(array $params = []): array
    {
        $params = $this->validateListParams($params);

        $search = $params['search'] ?? null;

        $query = $this->getQuery($search);
        $companyIds = $query->pluck('id')->toArray();

        return [
            'companyIds' => $companyIds,
        ];
    }

    /**
     * @param $search
     *
     * @return Company|\Illuminate\Database\Eloquent\Builder|mixed
     */
    protected function getQuery($search)
    {
        $tableName = (new Company())->getTable();

        return Company::query()->with(['contacts'])
            ->whereNull('deleted_at')
            ->where('in_customer', CallListController::IN_CUSTOMER_COMPANY)
            ->where('custom_status_id', Status::STATUS_IS_CLIENT)
            //search filter
            ->when($search, function ($query) use ($search, $tableName) {
                $query->where($tableName . '.name', 'like', '%' . $search . '%');
            });
    }

    /**
     * @param $companies
     * @param array $selectedCompany
     * @param array $selectedContact
     * @return array
     */
    public function formatBySelected($companies, array $selectedCompany = [], array $selectedContact = []): array
    {
        $data = [];
        foreach ($companies->items() as $company) {
            $contacts = [];
            $isCompanyChecked = in_array($company->id, $selectedCompany);

            if ($company->contacts) {
                foreach ($company->contacts as $contact) {
                    $contacts[] = [
                        'id' => $contact->primary_id,
                        'name' => $contact->name,
                        'checked' => $isCompanyChecked || in_array($contact->primary_id, $selectedContact),
                    ];
                }
            }

            $data[] = [
                'id' => $company->id,
                'name' => $company->name,
                'contacts' => $contacts,
                'checked' => $isCompanyChecked,
                'checkedCount' => count(array_filter($contacts, function($contact) { return $contact['checked']; })),
                'openContacts' => false,
            ];
        }

        return $data;
    }
}
