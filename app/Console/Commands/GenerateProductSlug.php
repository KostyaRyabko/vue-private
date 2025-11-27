<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateProductSlug extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate_product:slug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
    public function handle()
    {
        \Log::info('start generate_product:slug ' . date('Y-m-d H:i:s'));
        $this->info('Start');
        Product::all()->each(function (Product $product) {
            $product->slug = $product->generateSlug(Product::class, $product->name);
            $product->save();
        });
        $this->info('Finish');
        \Log::info('end generate_product:slug ' . date('Y-m-d H:i:s'));
    }
}
