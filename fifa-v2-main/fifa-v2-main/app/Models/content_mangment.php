<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class content_mangment extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'service1',
        'service2',
        'service3',
        'service4',
        'status',
        'order',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Get the full URL for the image
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    // Check if image exists
    public function hasImage()
    {
        return $this->image && file_exists(storage_path('app/public/' . $this->image));
    }

    // Get image path for storage
    public function getImagePathAttribute()
    {
        if ($this->image) {
            return storage_path('app/public/' . $this->image);
        }
        return null;
    }

    // Delete image file
    public function deleteImage()
    {
        if ($this->image) {
            $imagePath = storage_path('app/public/' . $this->image);
            if (file_exists($imagePath)) {
                try {
                    unlink($imagePath);
                    \Log::info("Deleted image: " . $imagePath);
                    return true;
                } catch (\Exception $e) {
                    \Log::error("Failed to delete image: " . $e->getMessage());
                    return false;
                }
            }
        }
        return false;
    }

    // Boot method to handle model events
    protected static function boot()
    {
        parent::boot();

        // Delete image when model is deleted
        static::deleting(function ($content) {
            $content->deleteImage();
        });
    }
}
