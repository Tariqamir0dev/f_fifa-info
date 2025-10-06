<?php

namespace App\Repositories\Interfaces;

interface HomeRepositoryInterface
{
    /**
     * Get active content for home page
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveContent(int $limit = 6);

    /**
     * Get active social media platforms
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveSocialMedia();

    /**
     * Get active branches
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveBranches();

    /**
     * Get active company sections
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveCompanySections();
}
