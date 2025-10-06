<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'branch_number',
        'location',
        'phone',
        'whatsapp_phone',
        'email',
        'address',
        'manager_name',
        'manager_phone',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // Scope للحصول على الفروع النشطة فقط
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope لترتيب الفروع
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    // Get formatted phone number
    public function getFormattedPhoneAttribute()
    {
        if ($this->phone && trim($this->phone) !== '') {
            // إزالة المسافات والرموز
            $phone = preg_replace('/[^0-9]/', '', $this->phone);
            
            // تنسيق رقم الهاتف السعودي
            if (strlen($phone) == 10 && substr($phone, 0, 1) == '5') {
                return '+966' . $phone;
            } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '966') {
                return '+' . $phone;
            }
            
            return $this->phone;
        }
        return null;
    }

    // Get formatted manager phone
    public function getFormattedManagerPhoneAttribute()
    {
        if ($this->manager_phone && trim($this->manager_phone) !== '') {
            // إزالة المسافات والرموز
            $phone = preg_replace('/[^0-9]/', '', $this->manager_phone);
            
            // تنسيق رقم الهاتف السعودي
            if (strlen($phone) == 10 && substr($phone, 0, 1) == '5') {
                return '+966' . $phone;
            } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '966') {
                return '+' . $phone;
            }
            
            return $this->manager_phone;
        }
        return null;
    }

    // Get formatted WhatsApp phone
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

    // Get location coordinates (for future map integration)
    public function getLocationCoordinatesAttribute()
    {
        // يمكن إضافة تكامل مع خرائط جوجل في المستقبل
        return null;
    }

    // Get full address
    public function getFullAddressAttribute()
    {
        $address = $this->location;
        if ($this->address) {
            $address .= ', ' . $this->address;
        }
        return $address;
    }
}
