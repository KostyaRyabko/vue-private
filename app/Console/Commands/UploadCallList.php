<?php
declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\DataSynchronizationService;
use Illuminate\Console\Command;

/**
 *
 */
class UploadCallList extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'call:upload-call-list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Upload list';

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
     * @param DataSynchronizationService $dataSynchronizationService
     * @return int
     */
    public function handle(DataSynchronizationService $dataSynchronizationService)
    {
        \Log::info('start call:upload-call-list ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start syncing relation products.');
        $dataSynchronizationService->uploadCallList();
        $this->output->writeln('Done relation products synchronized.');
        \Log::info('end call:upload-call-list ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
