<?php

namespace App\Repositories;

use App\Repositories\Interfaces\HomeRepositoryInterface;
use App\Models\content_mangment;
use App\Models\SocialMedia;
use App\Models\Branch;
use App\Models\CompanySection;

class HomeRepository implements HomeRepositoryInterface
{
    /**
     * Get active content for home page
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveContent(int $limit = 6)
    {
        return content_mangment::where('is_active', true)
            ->orderBy('order', 'asc')
            ->take($limit)
            ->get();
    }

    /**
     * Get active social media platforms
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveSocialMedia()
    {
        return SocialMedia::active()->ordered()->get();
    }

    /**
     * Get active branches
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveBranches()
    {
        return Branch::active()->ordered()->get();
    }

    /**
     * Get active company sections
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveCompanySections()
    {
        return CompanySection::active()->ordered()->get();
    }
}
