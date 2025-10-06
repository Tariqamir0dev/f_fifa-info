<?php

namespace App\Repositories\Interfaces;

use App\Models\CompanySection;
use Illuminate\Database\Eloquent\Collection;

interface CompanySectionRepositoryInterface
{
    /**
     * Get all company sections ordered by order column
     *
     * @return Collection
     */
    public function getAllOrdered(): Collection;

    /**
     * Get active company sections ordered by order column
     *
     * @return Collection
     */
    public function getActiveOrdered(): Collection;

    /**
     * Find a company section by ID
     *
     * @param int $id
     * @return CompanySection|null
     */
    public function findById(int $id): ?CompanySection;

    /**
     * Create a new company section
     *
     * @param array $data
     * @return CompanySection
     */
    public function create(array $data): CompanySection;

    /**
     * Update a company section
     *
     * @param CompanySection $companySection
     * @param array $data
     * @return bool
     */
    public function update(CompanySection $companySection, array $data): bool;

    /**
     * Delete a company section
     *
     * @param CompanySection $companySection
     * @return bool
     */
    public function delete(CompanySection $companySection): bool;

    /**
     * Toggle company section active status
     *
     * @param CompanySection $companySection
     * @return bool
     */
    public function toggleStatus(CompanySection $companySection): bool;
}
