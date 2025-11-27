<?php

namespace App\Services;

use App\Http\Controllers\CRM\CallListController;
use App\Models\Category;
use App\Models\CRM\CallList;
use App\Models\CRM\CallListCompany;
use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use App\Models\AttributeRelations;
use App\Models\File;
use App\Models\Image;
use App\Models\ImportedTranslation;
use App\Models\MappedCategory;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductCategoryParameter;
use App\Models\RelationProducts;
use App\Models\Translate;
use Box\Spout\Common\Exception\IOException;
use Box\Spout\Common\Exception\UnsupportedTypeException;
use Box\Spout\Reader\Exception\ReaderNotOpenedException;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image as ImageFacade;
use Rap2hpoutre\FastExcel\FastExcel;

class DataSynchronizationService
{

    /**
     * @var ApiService
     */
    private $apiService;

    private $amountLang;

    /**
     * SynchronizationCategoryService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->amountLang = count(config('locales.supported')) - 1;
        $this->apiService = $apiService;
    }

    /**
     * @return bool
     */
    public function categorySynchronization()
    {
        $response = $this->apiService->getCategories();

        $responseWithIds = [];
        foreach ($response as $item) {
            $responseWithIds[$item['id']] = $item;
        }

        $categories = [];
        $loans = [];
        if (is_array($response)) {
            $now = now();
            // we divide the categories that need to be combined with tools
            foreach ($response as $item) {
                if ($item['type'] != 'loan' && $item['type'] != 'package') {

                    if (!empty($item['image'])) {
                        $item['image'] = $this->storeImage($item['image']);
                    }

                    $categories[] = $item + [
                            'created_at' => $now,
                            'updated_at' => $now
                        ];
                } else {
                    if (isset($item['image'])) unset($item['image']);

                    $loans[] = $item + [
                            'created_at' => $now,
                            'updated_at' => $now
                        ];
                }
            }
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Category::truncate();
            MappedCategory::truncate();

            Category::insert($categories);
            MappedCategory::insert($loans);

            // combine or create new categories
            $mappedCat = MappedCategory::where('type', 'loan')->orderBy('parent_id')->get();
            foreach ($mappedCat as $category) {
                $toolCat = Category::where('name', $category->name)->where('type', 'tool')->first();
                if ($toolCat) {
                    $category->tool_id = $toolCat->id;
                    $category->tool_parent_id = $toolCat->parent_id;
                    $category->save();
                } else {
                    if (is_null($category->parent_id)) {
                        $createParameters = [
                            'name' => $category->name,
                            'type' => 'tool'
                        ];
                        if (isset($responseWithIds[$category->id]['image'])) {
                            $createParameters['image'] = $this->storeImage($responseWithIds[$category->id]['image']);
                        }
                        $newCat = Category::create($createParameters);
                        $category->tool_id = $newCat->id;
                        $category->save();
                    } else {
                        $parentMappedCat = MappedCategory::find($category->parent_id);
                        if ($parentMappedCat) {
                            $createParameters = [
                                'name' => $category->name,
                                'parent_id' => $parentMappedCat->tool_id,
                                'type' => 'tool'
                            ];
                            if (isset($responseWithIds[$category->id]['image'])) {
                                $createParameters['image'] = $this->storeImage($responseWithIds[$category->id]['image']);
                            }
                            $newCat = Category::create($createParameters);
                            $category->tool_id = $newCat->id;
                            $category->tool_parent_id = $parentMappedCat->tool_id;
                            $category->save();
                        } else {
                            $createParameters = [
                                'name' => $category->name,
                                'type' => 'tool'
                            ];
                            if (isset($responseWithIds[$category->id]['image'])) {
                                $createParameters['image'] = $this->storeImage($responseWithIds[$category->id]['image']);
                            }
                            $newCat = Category::create($createParameters);
                            $category->tool_id = $newCat->id;
                            $category->save();
                        }
                    }
                }
            }

            // combine or create new categories
            $mappedCat = MappedCategory::where('type', 'package')->orderBy('parent_id')->get();
            foreach ($mappedCat as $category) {
                $toolCat = Category::where('name', $category->name)->where('type', 'tool')->first();
                if ($toolCat) {
                    $category->tool_id = $toolCat->id;
                    $category->tool_parent_id = $toolCat->parent_id;
                    $category->save();
                } else {
                    if (is_null($category->parent_id)) {
                        $createParameters = [
                            'name' => $category->name,
                            'type' => 'tool'
                        ];
                        if (isset($responseWithIds[$category->id]['image'])) {
                            $createParameters['image'] = $this->storeImage($responseWithIds[$category->id]['image']);
                        }
                        $newCat = Category::create($createParameters);
                        $category->tool_id = $newCat->id;
                        $category->save();
                    } else {
                        $parentMappedCat = MappedCategory::find($category->parent_id);
                        if ($parentMappedCat) {
                            $createParameters = [
                                'name' => $category->name,
                                'parent_id' => $parentMappedCat->tool_id,
                                'type' => 'tool'
                            ];
                            if (isset($responseWithIds[$category->id]['image'])) {
                                $createParameters['image'] = $this->storeImage($responseWithIds[$category->id]['image']);
                            }
                            $newCat = Category::create($createParameters);
                            $category->tool_id = $newCat->id;
                            $category->tool_parent_id = $parentMappedCat->tool_id;
                            $category->save();
                        } else {
                            $createParameters = [
                                'name' => $category->name,
                                'type' => 'tool'
                            ];
                            if (isset($responseWithIds[$category->id], $responseWithIds[$category->id]['image'])) {
                                $createParameters['image'] = $this->storeImage($responseWithIds[$category->id]['image']);
                            }
                            $newCat = Category::create($createParameters);
                            $category->tool_id = $newCat->id;
                            $category->save();
                        }
                    }
                }
            }
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->deleteCategoriesWithoutParent();
            // checking the availability of translations
            $this->checkTranslations();
            return true;
        }
        return false;
    }

    public function checkTranslations()
    {
        $categories = Category::withCount('translate')->get();
        foreach ($categories as $category) {
            if ($category->translate_count !== $this->amountLang) {
                $translations = ImportedTranslation::whereType(ImportedTranslation::TYPE_CATEGORY)->whereOrigin($category->name)->get();
                foreach ($translations as $translation) {
                    Translate::updateOrCreate(
                        [
                            'translate_id' => $category->id,
                            'lang' => $translation->lang,
                            'translate_type' => Category::class
                        ],
                        [
                            'content' => $translation->translate
                        ]
                    );
                }
            }
        }
    }
    public function deleteCategoriesWithoutParent()
    {
        Category::all()->each(function ($category) {
            if (!empty($category->parent_id)) {
                if (empty($this->findCategoryById($category->parent_id))) {
                    $category->delete();
                }
            }
        });
    }

    /**
     * @param $parent_id
     * @return Category|Category[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Model|null
     */
    public function findCategoryById($parent_id)
    {
        return Category::find($parent_id);
    }

    public function synchronizationParameters(): void
    {
        $parameters = $this->apiService->getInventoryParameters();
        $now = now();
        foreach ($parameters as &$parameter) {
            $parameter['created_at'] = $now;
            $parameter['updated_at'] = $now;
        }
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Parameter::truncate();
        Parameter::insert($parameters);
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function synchronizationProducts(): void
    {
        $products = $this->apiService->getInventoryList();
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ProductCategoryParameter::truncate();
        AttributeRelations::truncate();
        Image::truncate();
        File::truncate();
        Product::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        foreach ($products as $product) {
            try {
                // TODO check categoryId in categories table
                $productInstance = Product::create([
                    'primary_id' => $product['id'],
                    'category_id' => $this->getCategoryId($product['id'], $product['category_id']),
                    'article_number' => $product['article_number'] ?? null,
                    'name' => $product['name'],
                    'description' => $product['meta']['description'] ?? '',
                    'quantity_per_package' => in_array($product['type'], ['material', 'clothes', 'transfers']) ? $product['quantity_per_package'] ?? 1 : 1,
                    'sell_as' => $product['type'] == 'material' ? (int)$product['sell_as'] : 0,
                    'sell_as_locked' => $product['type'] == 'material' ? (int)$product['sell_as_locked'] : 0,
                    'type' => $product['type'] ?? '',
                    'unit' => $product['unit'] ?? '',
                    'report_count' => $product['report_count'] ?? null,
                    'elements' => $product['jsonList'] ?? null,
                    'customer_id' => $product['customer_id'] ?? null,
                    'image' => $this->storeImage($this->getPrimaryImageUrl($product['meta']['images'] ?? [])),
                    'price' => $product['price'] ?? null,
                    'cost_price' => $product['cost_price'] ?? 0,
                    'belstroj_price' => $product['belstroj_price_a_day'] ?? null
                ]);
                $this->saveProductParameters($product['meta']['parameters'], $productInstance);

                if ($product['type'] == 'clothes' && !empty($product['attributes'])) {
                    foreach ($product['attributes'] as $pattr) {
                        AttributeRelations::create([
                            'value_id' => $pattr['value_id'],
                            'attribute_id' => $pattr['attribute_id'],
                            'product_id' => $productInstance->id
                        ]);
                    }
                }
                foreach ($product['meta']['images'] as $image) {
                    if (!is_null($path = $this->storeImage($image['url']))) {
                        $productInstance->images()->create([
                            'product_id' => $productInstance->id,
                            'url' => $path,
                            'primary' => $image['primary'],
                        ]);
                    }
                }

                foreach ($product['meta']['files'] as $file) {
                    if (!is_null($token = $this->storeFile($file['url']))) {
                        $productInstance->files()->create([
                            'name' => $file['name'],
                            'token' => $token,
                            'size' => $file['size'],
                            'mime' => $file['mime']
                        ]);
                    }
                }

                if (!empty($product['subclothes'])) {
                    foreach ($product['subclothes'] as $subproduct) {
                        $subImages = (isset($subproduct['meta']['images']) && !empty($subproduct['meta']['images'])) ? $subproduct['meta']['images'] : ((isset($product['meta']['images']) && !empty($product['meta']['images'])) ? $product['meta']['images'] : []);
                        $subProductInstance = Product::create([
                            'primary_id' => $subproduct['id'],
                            'category_id' => $this->getCategoryId($subproduct['id'], $subproduct['category_id']),
                            'article_number' => $subproduct['article_number'] ?? null,
                            'name' => $subproduct['name'],
                            'description' => (isset($subproduct['meta']['description']) && !empty($subproduct['meta']['description'])) ? $subproduct['meta']['description'] : ((isset($product['meta']['description']) && !empty($product['meta']['description'])) ? $product['meta']['description'] : ''),
                            'quantity_per_package' => $subproduct['quantity_per_package'] ?? 1,
                            'sell_as' => $subproduct['type'] == 'material' ? (int)$product['sell_as'] : 0,
                            'sell_as_locked' => $subproduct['type'] == 'material' ? (int)$subproduct['sell_as_locked'] : 0,
                            'type' => $subproduct['type'] ?? '',
                            'unit' => $subproduct['unit'] ?? '',
                            'parent' => $productInstance->id,
                            'report_count' => $subproduct['report_count'] ?? null,
                            'elements' => $subproduct['jsonList'] ?? null,
                            'image' => $this->storeImage($this->getPrimaryImageUrl($subImages)),
                            'price' => $subproduct['price'] ?? null,
                            'cost_price' => $subproduct['cost_price'] ?? 0,
                            'belstroj_price' => $subproduct['belstroj_price_a_day'] ?? null
                        ]);

                        if (!empty($subproduct['attributes'])) {
                            foreach ($subproduct['attributes'] as $pattr) {
                                AttributeRelations::create([
                                    'value_id' => $pattr['value_id'],
                                    'attribute_id' => $pattr['attribute_id'],
                                    'product_id' => $subProductInstance->id
                                ]);
                            }
                        }

                        $this->saveProductParameters($subproduct['meta']['parameters'], $subProductInstance);
                        if (isset($subproduct['meta']['images']) && !empty($subproduct['meta']['images'])) {
                            foreach ($subproduct['meta']['images'] as $image) {
                                if (!is_null($path = $this->storeImage($image['url']))) {
                                    $subProductInstance->images()->create([
                                        'product_id' => $subProductInstance->id,
                                        'url' => $path,
                                        'primary' => $image['primary'],
                                    ]);
                                }
                            }
                        } else if (isset($product['meta']['images']) && !empty($product['meta']['images'])) {
                            foreach ($product['meta']['images'] as $image) {
                                if (!is_null($path = $this->storeImage($image['url']))) {
                                    $subProductInstance->images()->create([
                                        'product_id' => $subProductInstance->id,
                                        'url' => $path,
                                        'primary' => $image['primary'],
                                    ]);
                                }
                            }
                        }

                        if (isset($subproduct['meta']['files']) && !empty($subproduct['meta']['files'])) {
                            foreach ($subproduct['meta']['files'] as $file) {
                                if (!is_null($token = $this->storeFile($file['url']))) {
                                    $subProductInstance->files()->create([
                                        'name' => $file['name'],
                                        'token' => $token,
                                        'size' => $file['size'],
                                        'mime' => $file['mime']
                                    ]);
                                }
                            }
                        } else if (isset($product['meta']['files']) && !empty($product['meta']['files'])) {
                            foreach ($product['meta']['files'] as $file) {
                                if (!is_null($token = $this->storeFile($file['url']))) {
                                    $subProductInstance->files()->create([
                                        'name' => $file['name'],
                                        'token' => $token,
                                        'size' => $file['size'],
                                        'mime' => $file['mime']
                                    ]);
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $exception) {
                \Log::info($exception->getMessage());
            }
        }
    }

    private function getCategoryId($productId, $categoryId)
    {
        if (preg_match('/^l|p-[0-9]+/', $productId)) {
            $mappedCategory = MappedCategory::find($categoryId);
            return $mappedCategory->tool_id ?? null;
        }
        return $categoryId;
    }

    private function storeImage(string $url): ?string
    {
        $name = $this->generateNewFileName($url);
        $w = config('image.resize_params.width');
        $h = config('image.resize_params.height');
        if (!Storage::disk('public')->exists($name)) {
            try {
                $this->resizeAndStoreImage($name, $url, $w, $h);
            } catch (\Exception $exception) {
                return null;
            }
        }
        return $name;
    }

    private function storeFile(string $url): ?string
    {
        $path = explode('/', $url);
        $token = last($path);
        $path = File::PATH_FILE . '/' . $token;
        if (!Storage::disk('public')->exists($path)) {
            try {
                Storage::disk('public')->put($path, file_get_contents($url));
            } catch (\Exception $exception) {
                return null;
            }
        }
        return $token;
    }

    private function resizeAndStoreImage($name, $url, $w = null, $h = null)
    {
        $canvas = ImageFacade::canvas($w, $h, '#FFFFFF');
        $img = ImageFacade::make(file_get_contents($url));
        $img->resize($w, $h, function ($constraint) {
            $constraint->aspectRatio();
        });
        $canvas->insert($img, 'center')
            ->encode('jpg')
            ->save(Storage::disk('public')->path($name));
    }

    private function generateNewFileName(string $name): string
    {
        $name = explode('/', $name);
        $name = last($name);
        $newName = explode('.', $name);
        return $newName[0] . '.jpg';
    }

    private function saveProductParameters(array $parameters, Product $productInstance): void
    {
        foreach ($parameters as $parameter) {
            $productInstance->productCategoryParameters()->create([
                'category_id' => $productInstance->category_id,
                'parameter_id' => $parameter['param_id'],
                'type' => Parameter::find($parameter['param_id'])->type,
                'value' => $parameter['value'],
            ]);
        }
    }

    private function getPrimaryImageUrl(array $images = [])
    {
        foreach ($images as $image) {
            if (isset($image['primary']) && $image['primary']) {
                return $image['url'];
            }
        }
        return '';
    }

    public function resizeImagesForProducts()
    {
        $products = $this->apiService->getInventoryList();
        $w = config('image.resize_params.width');
        $h = config('image.resize_params.height');

        foreach ($products as $product) {
            foreach ($product['meta']['images'] as $image) {
                $name = $this->generateNewFileName($image['url']);
                if (Storage::disk('public')->exists($name)) {
                    try {
                        $this->resizeAndStoreImage($name, $image['url'], $w, $h);
                    } catch (\Exception $exception) {
                        // skip
                    }
                }
            }
        }
    }

    public function synchronizationRelationProducts(): void
    {
        $products = $this->apiService->getRelationProducts();
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        RelationProducts::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($products as $product) {
            try {
                $relTypeSplitted = mb_strtolower(mb_substr($product['relatedProductType'], 0,1));
                $productTypeSplitted = mb_strtolower(mb_substr($product['productType'], 0,1));
                if ($product['productType'] == 'clothes') {
                    $productTypeSplitted = 'cl';
                }
                if ($product['productType'] == 'transfers') {
                    $productTypeSplitted = 'tr';
                }
                if ($product['relatedProductType'] == 'clothes') {
                    $relTypeSplitted = 'cl';
                }
                if ($product['relatedProductType'] == 'transfers') {
                    $relTypeSplitted = 'tr';
                }
                $checkRelatedProduct = Product::where('primary_id',$relTypeSplitted . '-' . $product['relatedProductId'])->first();
                $checkPrimaryProduct = Product::where('primary_id',$productTypeSplitted . '-' . $product['productId'])->first();
                if ($checkRelatedProduct !== null && $checkPrimaryProduct !== null) {
                    RelationProducts::create([
                        'product_id' => $productTypeSplitted . '-' . $product['productId'],
                        'relation_product_id' => $relTypeSplitted . '-' . $product['relatedProductId'],
                        'rate' => $product['rate'],
                        'user_add' => $product['userAdd'],
                    ]);
                }


            } catch (\Exception $exception) {
                \Log::info($exception->getMessage());
            }
        }
    }

    public function uploadCallList(): string
    {
        ini_set('max_execution_time', 1200);

        try {

            $file = CallList::orderBy('created_at', 'DESC')->first();

            (new FastExcel())->import('storage/' . $file->name, function ($line) use ($file) {

                $checkCompany = Company::where('name', $line['Företagsnamn'])->where('org_number', $line['Organisationsnummer'])->first();

                if ($checkCompany === null) {
                    $company = Company::create([
                        'name' => $line['Företagsnamn'],
                        'status_id' => null,
                        'in_progress' => CallListController::MOVE_TO_BACK_DEFAULT,
                        'org_number' => $line['Organisationsnummer'],
                        'phone' => $line['Telefon'],
                        'date_register' => $line['Reg.datum'],
                        'utd_adress' => $line['Utd.adress'],
                        'postnr_utd_adress' => $line['Postnr utd.adress'],
                        'postort_utd_adress' => $line['Postort utd.adress'],
                        'besoksadress' => $line['Besöksadress'],
                        'bes_postnr' => $line['Bes.postnr'],
                        'bes_postort' => $line['Bes.postort'],
                        'amount_of_workers' => $line['Antal anställda'],
                        'revenue' => $line['Omsättning'],
                        'profit_before_tax' => $line['Resultat före skatt'],
                    ]);

                    CallListCompany::create([
                        'company_id' => $company->id,
                        'call_list_id' => $file->id,
                    ]);
                }
            });

        } catch (IOException | UnsupportedTypeException | ReaderNotOpenedException $e) {
            return $e->getMessage();
        }

        return '';
    }
}
