<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\CRM\CrmFiles;
use App\Models\File;
use App\Models\Search;
use Illuminate\Support\Facades\Storage;

class DownloadService
{
    /**
     * @param string $token
     * @return array
     */
    public function download(string $token): array
    {
        $path = '';
        if ($file = File::whereToken($token)->first()) {
            $path = File::PATH_FILE . '/' . $file->token;
            $name = $file->name;
        } elseif ($file = CrmFiles::whereToken($token)->first()) {
            $path = $file->pieceOfPath();
            $name = $file->file_name;
        }
        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }
        return [
            'path' => $path,
            'name' => $name,
            'disk' => 'public'
        ];
    }

    /**
     * @return array
     */
    public function countOfSearch(): array
    {
        $clientSearches = $this->toArray($this->getSearchResults('client'));
        $sellerSearches = $this->toArray($this->getSearchResults('seller'));
        $anonymousSearches = $this->toArray($this->getSearchResults('anonymous'));
        $clientDistinct = $this->toArray($this->getDistinctSearchResults('client'));
        $sellerDistinct = $this->toArray($this->getDistinctSearchResults('seller'));
        $anonymousDistinct = $this->toArray($this->getDistinctSearchResults('anonymous'));

        return [
            $clientSearches,
            $anonymousSearches,
            $sellerSearches,
            $clientDistinct,
            $anonymousDistinct,
            $sellerDistinct
        ];
    }

    /**
     * @param $searches
     * @return array
     */
    private function toArray($searches): array
    {
        $requests = $this->countOfSearches($searches);
        $words = $this->countOfSearchWords($requests);

        return [$requests, $words];
    }

    /**
     * @param null $userFilter
     * @return array
     */
    private function getSearchResults($userFilter = null): array
    {
        if (!empty(request()->get('date_from')) && !empty(request()->get('date_to'))) {
            $search = Search::whereBetween('created_at', [request()->get('date_from'), request()->get('date_to')]);
        } else {
            $search = Search::query();
        }
        if ($userFilter == 'anonymous') {
            $search = $search->whereNull('user_id');
        } elseif ($userFilter == 'client') {
            $search = $search->where('user_id', 'like', 'u-%');
        } elseif ($userFilter == 'seller') {
            $search = $search->where('user_id', 'like', 's-%');
        }
        $search = $search->get();

        $arraySearch = [];
        foreach ($search as $item) {
            $arraySearch[] = strtolower($item->search);
        }
        return $arraySearch;
    }

    /**
     * @param null $userFilter
     * @return array
     */
    private function getDistinctSearchResults($userFilter = null): array
    {
        if (!empty(request()->get('date_from')) && !empty(request()->get('date_to'))) {
            $search = Search::whereBetween('created_at', [request()->get('date_from'), request()->get('date_to')]);
        } else {
            $search = Search::query();
        }
        if ($userFilter == 'anonymous') {
            $search = $search->whereNull('user_id');
        } elseif ($userFilter == 'client') {
            $search = $search->where('user_id', 'like', 'u-%');
        } elseif ($userFilter == 'seller') {
            $search = $search->where('user_id', 'like', 's-%');
        }
        $search = $search->distinct()->get(['user_id', 'search']);
        $arraySearch = [];
        foreach ($search as $item) {
            $arraySearch[] = strtolower($item->search);
        }
        return $arraySearch;
    }

    /**
     * @param array $arrayOfStrings
     * @return array
     */
    private function countOfSearches(array $arrayOfStrings): array
    {
        $searches = [];
        for ($i = 0; $i < count($arrayOfStrings); ++$i) {
            $key = $arrayOfStrings[$i];
            array_key_exists($key, $searches) ? ++$searches[$key] : $searches[$key] = 1;
        }
        return $searches;
    }

    /**
     * @param array $requests
     * @return array
     */
    private function countOfSearchWords(array $requests): array
    {
        $countOfWords = [];
        foreach ($requests as $key => $value) {
            $words = explode(" ", (string) $key);
            for ($i = 0; $i < count($words); ++$i) {
                $countOfWords[$words[$i]] =
                    array_key_exists($words[$i], $countOfWords) ? $countOfWords[$words[$i]] + $value : $value;
            }
        }
        return $countOfWords;
    }
}
