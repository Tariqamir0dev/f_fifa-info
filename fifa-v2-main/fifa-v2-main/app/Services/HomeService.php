<?php

namespace App\Services;

use App\Repositories\Interfaces\HomeRepositoryInterface;

class HomeService
{
    /**
     * The home repository instance
     *
     * @var HomeRepositoryInterface
     */
    protected $homeRepository;

    /**
     * Create a new service instance
     *
     * @param HomeRepositoryInterface $homeRepository
     */
    public function __construct(HomeRepositoryInterface $homeRepository)
    {
        $this->homeRepository = $homeRepository;
    }

    /**
     * Get all data needed for the home page
     *
     * @param int $contentLimit
     * @return array
     */
    public function getHomePageData(int $contentLimit = 6): array
    {
        return [
            'content' => $this->homeRepository->getActiveContent($contentLimit),
            'socialMedia' => $this->homeRepository->getActiveSocialMedia(),
            'branches' => $this->homeRepository->getActiveBranches(),
            'companySections' => $this->homeRepository->getActiveCompanySections(),
        ];
    }

    /**
     * Get active content for home page
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveContent(int $limit = 6)
    {
        return $this->homeRepository->getActiveContent($limit);
    }

    /**
     * Get active social media platforms
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveSocialMedia()
    {
        return $this->homeRepository->getActiveSocialMedia();
    }

    /**
     * Get active branches
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveBranches()
    {
        return $this->homeRepository->getActiveBranches();
    }

    /**
     * Get active company sections
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActiveCompanySections()
    {
        return $this->homeRepository->getActiveCompanySections();
    }
}
