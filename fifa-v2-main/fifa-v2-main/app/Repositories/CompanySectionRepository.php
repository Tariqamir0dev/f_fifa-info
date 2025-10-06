<?php

namespace App\Repositories;

use App\Repositories\Interfaces\CompanySectionRepositoryInterface;
use App\Models\CompanySection;
use Illuminate\Database\Eloquent\Collection;

class CompanySectionRepository implements CompanySectionRepositoryInterface
{
    /**
     * Get all company sections ordered by order column
     *
     * @return Collection
     */
    public function getAllOrdered(): Collection
    {
        return CompanySection::ordered()->get();
    }

    /**
     * Get active company sections ordered by order column
     *
     * @return Collection
     */
    public function getActiveOrdered(): Collection
    {
        return CompanySection::active()->ordered()->get();
    }

    /**
     * Find a company section by ID
     *
     * @param int $id
     * @return CompanySection|null
     */
    public function findById(int $id): ?CompanySection
    {
        return CompanySection::find($id);
    }

    /**
     * Create a new company section
     *
     * @param array $data
     * @return CompanySection
     */
    public function create(array $data): CompanySection
    {
        return CompanySection::create($data);
    }

    /**
     * Update a company section
     *
     * @param CompanySection $companySection
     * @param array $data
     * @return bool
     */
    public function update(CompanySection $companySection, array $data): bool
    {
        return $companySection->update($data);
    }

    /**
     * Delete a company section
     *
     * @param CompanySection $companySection
     * @return bool
     */
    public function delete(CompanySection $companySection): bool
    {
        return $companySection->delete();
    }

    /**
     * Toggle company section active status
     *
     * @param CompanySection $companySection
     * @return bool
     */
    public function toggleStatus(CompanySection $companySection): bool
    {
        return $companySection->update(['is_active' => !$companySection->is_active]);
    }
}
