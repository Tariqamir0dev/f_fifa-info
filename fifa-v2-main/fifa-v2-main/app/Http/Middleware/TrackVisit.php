<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\VisitTracker;
use Illuminate\Support\Facades\Log;

class TrackVisit
{
    private $visitTracker;

    public function __construct(VisitTracker $visitTracker)
    {
        $this->visitTracker = $visitTracker;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // تسجيل الزيارة بشكل غير متزامن (لا يؤثر على الأداء)
        try {
            $this->visitTracker->track($request);
        } catch (\Exception $e) {
            // تسجيل الخطأ فقط بدون إيقاف الطلب
            Log::error('Visit tracking failed: ' . $e->getMessage());
        }

        return $next($request);
    }
}
