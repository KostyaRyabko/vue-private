<?php

namespace App\Console\Commands;

use App\Services\DataSynchronizationService;
use Illuminate\Console\Command;

class ResizeImageForProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:resize-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resize image for products';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(DataSynchronizationService $dataSynchronizationService)
    {
        \Log::info('start products:resize-images ' . date('Y-m-d H:i:s'));
        $dataSynchronizationService->resizeImagesForProducts();
        \Log::info('end products:resize-images ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
