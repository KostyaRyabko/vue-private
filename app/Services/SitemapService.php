<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapService
{
    private $category;
    private $product;
    private $fileNameXML = 'sitemap.xml';

    /**
     * List priority
     * @var array
     */
    private $priority = [
        '/' => 1,
        'about-us' => 0.9,
        'contact-us' => 0.9,
        'produkt' => 0.8,
        'kategori' => 0.8
    ];

    /**
     * Static pages
     * @var string[]
     */
    private $staticPages = [
        '/',
        'about-us',
        'contact-us'
    ];

    public function __construct(Category $category, Product $product)
    {
        $this->category = $category;
        $this->product = $product;
    }

    /**
     * Create file sitemap
     */
    public function createSitemapXML()
    {
        $sitemap = Sitemap::create();
        $this->addStaticPages($sitemap);
        $this->addCategories($sitemap);
        $this->addProducts($sitemap);
        $this->saveXMLFile($sitemap, $this->fileNameXML);
    }

    /**
     * Save generated file
     * @param $sitemap
     * @param $fileName
     * @return mixed
     */
    public function saveXMLFile($sitemap, $fileName)
    {
        return $sitemap->writeToFile(public_path($fileName));
    }

    /**
     * Add static pages
     * @param Sitemap $sitemap
     */
    public function addStaticPages(Sitemap $sitemap)
    {
        foreach ($this->getStaticPages() as $staticPage) {
            foreach ($this->getLocales() as $locale) {
                $locale = $locale == 'sv' ? '' : $locale;
                if ($staticPage == '/') {
                    $sitemap->add(Url::create($locale.'/')
                        ->setPriority($this->getPriority($staticPage)));
                    continue;
                }
                $sitemap->add(Url::create($locale . '/' . $staticPage)
                    ->setPriority($this->getPriority($staticPage)));
            };
        }
        return $sitemap;
    }

    /**
     * Add categories
     * @param Sitemap $sitemap
     * @return Sitemap
     */
    public function addCategories(Sitemap $sitemap)
    {
        $this->category->all()->each(function (Category $category) use ($sitemap) {
            foreach ($this->getLocales() as $locale) {
                $locale = $locale == 'sv' ? '' : $locale;
                $sitemap->add(Url::create($locale . '/kategori' . '/' . $category->getUriString())
                    ->setPriority($this->getPriority('kategori')));
            }
        });
        return $sitemap;
    }

    /**
     * Add products
     * @param Sitemap $sitemap
     * @return Sitemap
     */
    public function addProducts(Sitemap $sitemap)
    {
        $this->product->all()->each(function (Product $product) use ($sitemap) {
            foreach ($this->getLocales() as $locale) {
                $locale = $locale == 'sv' ? '' : $locale;
                $sitemap->add(Url::create($locale . '/produkt' . '/' . $product->slug ?? $product->id)
                    ->setPriority($this->getPriority('produkt')));
            }
        });
        return $sitemap;
    }

    /**
     * Get static pages
     * @return string[]
     */
    protected function getStaticPages(): array
    {
        return $this->staticPages;
    }

    /**
     * Get priority
     * @param $key
     * @return mixed
     */
    public function getPriority($key)
    {
        return $this->priority[$key];
    }

    /**
     * Get supported locales
     * @return \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    public function getLocales()
    {
        return config('locales.supported');
    }
}
