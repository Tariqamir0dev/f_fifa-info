<?php

namespace App\Jobs;

use App\Models\Visit;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AggregateVisitsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $date;

    /**
     * Create a new job instance.
     */
    public function __construct($date = null)
    {
        $this->date = $date ?? Carbon::yesterday();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $date = Carbon::parse($this->date);
        
        // تجميع حسب الأجهزة
        $this->aggregateByMetric($date, 'device', 'device_type');
        
        // تجميع حسب نظام التشغيل
        $this->aggregateByMetric($date, 'os', 'os');
        
        // تجميع حسب المتصفح
        $this->aggregateByMetric($date, 'browser', 'browser');
        
        // تجميع حسب الصفحات
        $this->aggregateByMetric($date, 'page', 'path');
    }

    /**
     * تجميع البيانات حسب metric معين
     */
    private function aggregateByMetric($date, $metricType, $column)
    {
        $stats = Visit::whereDate('visited_at', $date)
            ->notBot()
            ->select($column)
            ->selectRaw('COUNT(*) as visits_count')
            ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_visitors')
            ->groupBy($column)
            ->get();

        foreach ($stats as $stat) {
            DB::table('visit_stats')->updateOrInsert(
                [
                    'stat_date' => $date->format('Y-m-d'),
                    'stat_hour' => null,
                    'metric_type' => $metricType,
                    'metric_value' => $stat->$column ?? 'unknown',
                ],
                [
                    'visits_count' => $stat->visits_count,
                    'unique_visitors' => $stat->unique_visitors,
                    'updated_at' => now(),
                ]
            );
        }
    }
}
