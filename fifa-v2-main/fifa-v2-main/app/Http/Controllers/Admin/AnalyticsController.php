<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * عرض صفحة الإحصائيات
     */
    public function index()
    {
        return view('admin.pages.analytics.index');
    }

    /**
     * نظرة عامة على الإحصائيات
     */
    public function overview(Request $request)
    {
        $from = $request->get('from') ? Carbon::parse($request->get('from')) : Carbon::today()->subDays(30);
        $to = $request->get('to') ? Carbon::parse($request->get('to')) : Carbon::today();

        $data = [
            'total_visits' => Visit::notBot()->inPeriod($from, $to)->count(),
            'unique_visitors' => Visit::getUniqueVisitorsCount($from, $to),
            'today_visits' => Visit::notBot()->today()->count(),
            'today_unique' => Visit::notBot()->today()->distinct('visitor_hash')->count('visitor_hash'),
            'week_visits' => Visit::notBot()->thisWeek()->count(),
            'week_unique' => Visit::notBot()->thisWeek()->distinct('visitor_hash')->count('visitor_hash'),
            'month_visits' => Visit::notBot()->thisMonth()->count(),
            'month_unique' => Visit::notBot()->thisMonth()->distinct('visitor_hash')->count('visitor_hash'),
        ];

        return response()->json($data);
    }

    /**
     * إحصائيات الأجهزة
     */
    public function devices(Request $request)
    {
        $from = $request->get('from') ? Carbon::parse($request->get('from')) : Carbon::today()->subDays(30);
        $to = $request->get('to') ? Carbon::parse($request->get('to')) : Carbon::today();

        $devices = Visit::notBot()
            ->inPeriod($from, $to)
            ->select('device_type')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_count')
            ->groupBy('device_type')
            ->get()
            ->map(function($item) {
                return [
                    'label' => ucfirst($item->device_type ?? 'Unknown'),
                    'value' => $item->count,
                    'unique' => $item->unique_count,
                ];
            });

        return response()->json($devices);
    }

    /**
     * إحصائيات أنظمة التشغيل
     */
    public function operatingSystems(Request $request)
    {
        $from = $request->get('from') ? Carbon::parse($request->get('from')) : Carbon::today()->subDays(30);
        $to = $request->get('to') ? Carbon::parse($request->get('to')) : Carbon::today();

        $os = Visit::notBot()
            ->inPeriod($from, $to)
            ->select('os')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_count')
            ->groupBy('os')
            ->orderByDesc('count')
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->os ?? 'Unknown',
                    'value' => $item->count,
                    'unique' => $item->unique_count,
                ];
            });

        return response()->json($os);
    }

    /**
     * إحصائيات المتصفحات
     */
    public function browsers(Request $request)
    {
        $from = $request->get('from') ? Carbon::parse($request->get('from')) : Carbon::today()->subDays(30);
        $to = $request->get('to') ? Carbon::parse($request->get('to')) : Carbon::today();

        $browsers = Visit::notBot()
            ->inPeriod($from, $to)
            ->select('browser')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_count')
            ->groupBy('browser')
            ->orderByDesc('count')
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->browser ?? 'Unknown',
                    'value' => $item->count,
                    'unique' => $item->unique_count,
                ];
            });

        return response()->json($browsers);
    }

    /**
     * أكثر الصفحات زيارة
     */
    public function topPages(Request $request)
    {
        $from = $request->get('from') ? Carbon::parse($request->get('from')) : Carbon::today()->subDays(30);
        $to = $request->get('to') ? Carbon::parse($request->get('to')) : Carbon::today();
        $limit = $request->get('limit', 10);

        $pages = Visit::getTopPages($limit, $from, $to);

        return response()->json($pages);
    }

    /**
     * الخط الزمني للزيارات
     */
    public function timeline(Request $request)
    {
        $from = Carbon::parse($request->get('from', Carbon::today()->subDays(30)));
        $to = Carbon::parse($request->get('to', Carbon::today()));
        $groupBy = $request->get('group_by', 'day'); // hour, day, week, month

        $visits = Visit::notBot()
            ->whereBetween('visited_at', [$from, $to])
            ->selectRaw($this->getTimelineGrouping($groupBy) . ' as period')
            ->selectRaw('COUNT(*) as visits')
            ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_visitors')
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        return response()->json($visits);
    }

    /**
     * تحديد طريقة التجميع الزمني
     */
    private function getTimelineGrouping($groupBy)
    {
        switch ($groupBy) {
            case 'hour':
                return 'DATE_FORMAT(visited_at, "%Y-%m-%d %H:00:00")';
            case 'week':
                return 'YEARWEEK(visited_at)';
            case 'month':
                return 'DATE_FORMAT(visited_at, "%Y-%m")';
            default:
                return 'DATE(visited_at)';
        }
    }

    /**
     * تصدير البيانات إلى CSV
     */
    public function export(Request $request)
    {
        $from = $request->get('from') ? Carbon::parse($request->get('from')) : Carbon::today()->subDays(30);
        $to = $request->get('to') ? Carbon::parse($request->get('to')) : Carbon::today();

        $visits = Visit::notBot()
            ->inPeriod($from, $to)
            ->select('visited_at', 'path', 'device_type', 'os', 'browser', 'referrer')
            ->orderBy('visited_at', 'desc')
            ->get();

        $filename = 'analytics_' . Carbon::now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function() use ($visits) {
            $file = fopen('php://output', 'w');
            
            // BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, ['التاريخ', 'الوقت', 'الصفحة', 'الجهاز', 'نظام التشغيل', 'المتصفح', 'المصدر']);

            foreach ($visits as $visit) {
                fputcsv($file, [
                    $visit->visited_at->format('Y-m-d'),
                    $visit->visited_at->format('H:i:s'),
                    $visit->path,
                    $visit->device_type ?? 'Unknown',
                    $visit->os ?? 'Unknown',
                    $visit->browser ?? 'Unknown',
                    $visit->referrer ?? 'Direct',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
