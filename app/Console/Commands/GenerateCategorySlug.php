<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateCategorySlug extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate_category:slug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate category slug';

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
        \Log::info('start generate_category:slug ' . date('Y-m-d H:i:s'));
        $this->info('Start');
        Category::all()->each(function (Category $category) {
            $category->slug = $category->generateSlug(Category::class, $category->name);
            $category->save();
        });
        $this->info('Finish');
        \Log::info('end generate_category:slug ' . date('Y-m-d H:i:s'));
    }
}
