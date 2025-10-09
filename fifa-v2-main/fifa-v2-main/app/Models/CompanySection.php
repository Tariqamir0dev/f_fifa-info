<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CompanySection extends Model
{
    protected $fillable = [
        'name',
        'description',
        'icon',
        'contact_number',
        'whatsapp_phone',
        'url',
        'url_button_text',
        'color',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // Scope للحصول على الأقسام النشطة فقط
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope لترتيب الأقسام
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    // Get formatted contact number
    public function getFormattedContactNumberAttribute()
    {
        if ($this->contact_number && trim($this->contact_number) !== '') {
            // إزالة المسافات والرموز
            $phone = preg_replace('/[^0-9]/', '', $this->contact_number);
            
            // تنسيق رقم الهاتف السعودي
            if (strlen($phone) == 10 && substr($phone, 0, 1) == '5') {
                return '+966' . $phone;
            } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '966') {
                return '+' . $phone;
            }
            
            return $this->contact_number;
        }
        return null;
    }

    // Get formatted WhatsApp number
    public function getFormattedWhatsappPhoneAttribute()
    {
        if ($this->whatsapp_phone && trim($this->whatsapp_phone) !== '') {
            // إزالة المسافات والرموز
            $phone = preg_replace('/[^0-9]/', '', $this->whatsapp_phone);
            
            // تنسيق رقم الهاتف السعودي
            if (strlen($phone) == 10 && substr($phone, 0, 1) == '5') {
                return '+966' . $phone;
            } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '966') {
                return '+' . $phone;
            }
            
            return $this->whatsapp_phone;
        }
        return null;
    }

    // Get icon HTML
    public function getIconHtmlAttribute()
    {
        if (str_contains($this->icon, '<svg')) {
            return $this->icon;
        }
        
        // Default icons for common sections
        $defaultIcons = [
            'sales' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>',
            'support' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"/></svg>',
            'technical' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
            'marketing' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>',
            'hr' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>',
            'finance' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>',
            'operations' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>',
            'quality' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ];

        return $defaultIcons[strtolower($this->icon)] ?? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
    }

    // Get short description
    public function getShortDescriptionAttribute()
    {
        return Str::limit($this->description, 100);
    }

    // Get formatted URL
    public function getFormattedUrlAttribute()
    {
        if ($this->url && trim($this->url) !== '') {
            // إضافة http:// إذا لم يكن موجوداً
            if (!preg_match('/^https?:\/\//', $this->url)) {
                return 'http://' . $this->url;
            }
            return $this->url;
        }
        return null;
    }
}
