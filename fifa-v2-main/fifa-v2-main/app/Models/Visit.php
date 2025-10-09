<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visit extends Model
{
    protected $fillable = [
        'visitor_hash',
        'session_id',
        'path',
        'method',
        'device_type',
        'os',
        'browser',
        'referrer',
        'country_code',
        'ip_hash',
        'user_agent',
        'is_bot',
        'duration',
        'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
        'is_bot' => 'boolean',
    ];

    /**
     * Scope: استبعاد البوتات
     */
    public function scopeNotBot($query)
    {
        return $query->where('is_bot', false);
    }

    /**
     * Scope: الزيارات في فترة محددة
     */
    public function scopeInPeriod($query, $from, $to)
    {
        return $query->whereBetween('visited_at', [
            Carbon::parse($from), 
            Carbon::parse($to)
        ]);
    }

    /**
     * Scope: زيارات اليوم
     */
    public function scopeToday($query)
    {
        return $query->whereDate('visited_at', Carbon::today());
    }

    /**
     * Scope: زيارات هذا الأسبوع
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('visited_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    }

    /**
     * Scope: زيارات هذا الشهر
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('visited_at', Carbon::now()->month)
                     ->whereYear('visited_at', Carbon::now()->year);
    }

    /**
     * Scope: حسب نوع الجهاز
     */
    public function scopeByDevice($query, $deviceType)
    {
        return $query->where('device_type', $deviceType);
    }

    /**
     * الحصول على عدد الزوار الفريدين
     */
    public static function getUniqueVisitorsCount($from = null, $to = null)
    {
        $query = self::notBot();
        
        if ($from && $to) {
            $query->inPeriod($from, $to);
        }
        
        return $query->distinct('visitor_hash')->count('visitor_hash');
    }

    /**
     * الحصول على أكثر الصفحات زيارة
     */
    public static function getTopPages($limit = 10, $from = null, $to = null)
    {
        $query = self::notBot();
        
        if ($from && $to) {
            $query->inPeriod($from, $to);
        }
        
        return $query->select('path')
                     ->selectRaw('COUNT(*) as visits')
                     ->selectRaw('COUNT(DISTINCT visitor_hash) as unique_visitors')
                     ->groupBy('path')
                     ->orderByDesc('visits')
                     ->limit($limit)
                     ->get();
    }
}
