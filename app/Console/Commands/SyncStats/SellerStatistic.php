<?php

namespace App\Console\Commands\SyncStats;

use App\Services\SynchronizationStatisticsService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SellerStatistic extends Command
{
    private const REQUEST_LOG_FILE_PATH = 'seller_stat_last_sync.json';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:seller_stats {startDate? : optional parameter in format (Y-m-d) }';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronization of statistics of sellers, startDate - optional parameter in format (Y-m-d)';
    /**
     * @var SynchronizationStatisticsService
     */
    private $service;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(SynchronizationStatisticsService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \Log::info('start sync:seller_stats ' . date('Y-m-d H:i:s'));
        $date = $this->argument('startDate')
            ? Carbon::parse($this->argument('startDate'))
            : $this->getSyncFromDate();

        $this->logRequestTime(now());

        $this->service->syncSellerStats($date);
        \Log::info('end sync:seller_stats ' . date('Y-m-d H:i:s'));
        return 0;
    }

    private function logRequestTime(Carbon $time): void
    {
        $data['time'] = $time->toString();
        Storage::put(self::REQUEST_LOG_FILE_PATH, json_encode($data));
    }

    private function getLastRequestTime(): ?Carbon
    {
        $time = null;

        if (Storage::exists(self::REQUEST_LOG_FILE_PATH)) {
            $data = json_decode(Storage::get(self::REQUEST_LOG_FILE_PATH), true);

            $time = new Carbon($data['time']);
        }

        return $time;
    }

    private function getSyncFromDate(): Carbon
    {
        $now = now();
        $lastRequestTime = $this->getLastRequestTime() ?? now();

        $nowHour = (clone $now)->startOfHour();
        $lastRequestHour = (clone $lastRequestTime)->startOfHour();

        if (!$nowHour->gt($lastRequestHour)) {
            return $now;
        } else {
            switch ($now->hour) {
                case 6:
                case 12:
                case 18:
                    return $now->subMonth();
                case 2:
                    return $now->subMonths($now->dayOfWeekIso === 6 ? 6 : 3);
                default:
                    return $now->subWeek();
            }
        }

    }
}
