<?php

namespace App\Services;

class UserAgentParser
{
    /**
     * قائمة بأنماط البوتات الشائعة
     */
    private static $botPatterns = [
        'bot', 'crawler', 'spider', 'crawling', 'googlebot', 'bingbot',
        'slurp', 'duckduckbot', 'baiduspider', 'yandexbot', 'facebookexternalhit',
        'twitterbot', 'rogerbot', 'linkedinbot', 'embedly', 'quora link preview',
        'showyoubot', 'outbrain', 'pinterest', 'developers.google.com',
        'whatsapp', 'telegram', 'slack', 'discord', 'prerender'
    ];

    /**
     * تحليل User Agent وإرجاع معلومات الجهاز
     */
    public function parse(string $userAgent): array
    {
        $userAgent = strtolower($userAgent);
        
        return [
            'device_type' => $this->getDeviceType($userAgent),
            'os' => $this->getOS($userAgent),
            'browser' => $this->getBrowser($userAgent),
            'is_bot' => $this->isBot($userAgent),
        ];
    }

    /**
     * تحديد نوع الجهاز
     */
    private function getDeviceType(string $ua): string
    {
        // Tablet detection
        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*mobile))/i', $ua)) {
            return 'tablet';
        }
        
        // Mobile detection
        if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', $ua)) {
            return 'mobile';
        }
        
        if (preg_match('/(iphone|ipod|mobile|blackberry|opera mini)/i', $ua)) {
            return 'mobile';
        }
        
        // Default to desktop
        return 'desktop';
    }

    /**
     * تحديد نظام التشغيل
     */
    private function getOS(string $ua): string
    {
        $os_array = [
            'iOS'           => '/(iphone|ipad|ipod)/i',
            'Android'       => '/android/i',
            'Windows'       => '/windows|win32|win64/i',
            'macOS'         => '/macintosh|mac os x/i',
            'Linux'         => '/linux/i',
            'Ubuntu'        => '/ubuntu/i',
            'Chrome OS'     => '/cros/i',
            'BlackBerry'    => '/blackberry/i',
        ];

        foreach ($os_array as $os => $pattern) {
            if (preg_match($pattern, $ua)) {
                return $os;
            }
        }

        return 'Other';
    }

    /**
     * تحديد المتصفح
     */
    private function getBrowser(string $ua): string
    {
        // ترتيب الفحص مهم (Edge قبل Chrome لأن Edge يحتوي على chrome في UA)
        $browsers = [
            'Edge'      => '/edg\//i',
            'Opera'     => '/opera|opr\//i',
            'Chrome'    => '/chrome/i',
            'Safari'    => '/safari/i',
            'Firefox'   => '/firefox|fxios/i',
            'IE'        => '/msie|trident/i',
            'Samsung'   => '/samsungbrowser/i',
            'UC'        => '/ucbrowser/i',
        ];

        foreach ($browsers as $browser => $pattern) {
            if (preg_match($pattern, $ua)) {
                return $browser;
            }
        }

        return 'Other';
    }

    /**
     * التحقق من كون الزائر بوت
     */
    private function isBot(string $ua): bool
    {
        foreach (self::$botPatterns as $pattern) {
            if (strpos($ua, $pattern) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * الحصول على معلومات مفصلة للـ user agent
     */
    public function getDetailedInfo(string $userAgent): array
    {
        $parsed = $this->parse($userAgent);
        
        return [
            'device_type' => $parsed['device_type'],
            'os' => $parsed['os'],
            'browser' => $parsed['browser'],
            'is_bot' => $parsed['is_bot'],
            'is_mobile' => $parsed['device_type'] === 'mobile',
            'is_desktop' => $parsed['device_type'] === 'desktop',
            'is_tablet' => $parsed['device_type'] === 'tablet',
        ];
    }
}

