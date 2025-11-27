<?php

namespace App\Console\Commands\Import;

use App\Imports\SaveAllCategoriesTranslations;
use App\Models\ImportedTranslation;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportCategoryTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import-category-translations {filename}';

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
     * @return int
     */
    public function handle()
    {
        \Log::info('start import-category-translations ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start importing category translations.');
        $fileName = $this->argument('filename');
        $path = resource_path() . '/import/' . $fileName;
        Excel::import(new SaveAllCategoriesTranslations(ImportedTranslation::TYPE_CATEGORY), $path);
        $this->output->writeln('Finish importing category translations.');
        \Log::info('end import-category-translations ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
