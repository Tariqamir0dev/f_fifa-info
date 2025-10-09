<?php

namespace App\Services;

use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class VisitTracker
{
    private $userAgentParser;

    public function __construct(UserAgentParser $userAgentParser)
    {
        $this->userAgentParser = $userAgentParser;
    }

    /**
     * تسجيل الزيارة
     */
    public function track(Request $request): void
    {
        // تجاهل الطلبات التي لا يجب تتبعها
        if ($this->shouldIgnore($request)) {
            return;
        }

        $visitorHash = $this->getOrCreateVisitorHash($request);
        $userAgent = $request->userAgent() ?? '';
        $parsedUA = $this->userAgentParser->parse($userAgent);

        // تسجيل الزيارة
        Visit::create([
            'visitor_hash' => $visitorHash,
            'session_id' => $request->session()->getId(),
            'path' => $this->cleanPath($request->path()),
            'method' => $request->method(),
            'device_type' => $parsedUA['device_type'],
            'os' => $parsedUA['os'],
            'browser' => $parsedUA['browser'],
            'referrer' => $this->cleanReferrer($request->header('referer')),
            'ip_hash' => $this->hashIP($request->ip()),
            'user_agent' => substr($userAgent, 0, 500),
            'is_bot' => $parsedUA['is_bot'],
            'visited_at' => now(),
        ]);
    }

    /**
     * التحقق من ضرورة تجاهل الطلب
     */
    private function shouldIgnore(Request $request): bool
    {
        $ignoredPaths = [
            'api/*',
            'admin/api/*',
            '_debugbar/*',
            'livewire/*',
            'horizon/*',
            'telescope/*',
            'storage/*',
            'css/*',
            'js/*',
            'images/*',
            'fonts/*',
            'favicon.ico',
            'robots.txt',
        ];

        $path = $request->path();

        foreach ($ignoredPaths as $pattern) {
            if (fnmatch($pattern, $path)) {
                return true;
            }
        }

        // تجاهل طلبات AJAX
        if ($request->ajax()) {
            return false; // يمكن تتبع AJAX حسب الحاجة
        }

        return false;
    }

    /**
     * الحصول على أو إنشاء معرف زائر مجهول
     */
    private function getOrCreateVisitorHash(Request $request): string
    {
        $cookieName = 'visitor_id';
        $visitorId = $request->cookie($cookieName);

        if (!$visitorId) {
            $visitorId = $this->generateVisitorId();
            
            // حفظ Cookie لمدة سنة
            Cookie::queue(
                $cookieName, 
                $visitorId, 
                525600, // دقائق = 1 سنة
                '/',
                null,
                false,
                true // httpOnly for security
            );
        }

        return hash('sha256', $visitorId . config('app.key'));
    }

    /**
     * توليد معرف زائر فريد
     */
    private function generateVisitorId(): string
    {
        return uniqid('visitor_', true) . '_' . bin2hex(random_bytes(16));
    }

    /**
     * تشفير IP للخصوصية
     */
    private function hashIP(?string $ip): ?string
    {
        if (!$ip) {
            return null;
        }

        return hash('sha256', $ip . config('app.key'));
    }

    /**
     * تنظيف المسار
     */
    private function cleanPath(string $path): string
    {
        // إزالة query strings للتجميع بشكل أفضل
        $path = parse_url($path, PHP_URL_PATH) ?? $path;
        
        // تحديد الطول الأقصى
        return substr($path, 0, 500);
    }

    /**
     * تنظيف الـ referrer
     */
    private function cleanReferrer(?string $referrer): ?string
    {
        if (!$referrer) {
            return null;
        }

        return substr($referrer, 0, 500);
    }
}

