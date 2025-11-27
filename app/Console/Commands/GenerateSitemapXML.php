<?php

namespace App\Console\Commands;

use App\Services\SitemapService;
use Illuminate\Console\Command;

class GenerateSitemapXML extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate file sitemap.xml';

    /**
     * List static pages
     * @var string[]
     */


    private $sitemapService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(SitemapService $sitemapService)
    {
        parent::__construct();
        $this->sitemapService = $sitemapService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \Log::info('start generate:sitemap ' . date('Y-m-d H:i:s'));
        $this->info('Start generating sitemap.xml');
        $this->sitemapService->createSitemapXML();
        $this->info('Finish generating sitemap.xml');
        \Log::info('end generate:sitemap ' . date('Y-m-d H:i:s'));
    }
}
