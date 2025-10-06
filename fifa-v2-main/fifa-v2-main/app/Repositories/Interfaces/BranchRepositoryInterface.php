<?php

namespace App\Repositories\Interfaces;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface BranchRepositoryInterface
{
    /**
     * Get all branches ordered by order column
     *
     * @return Collection
     */
    public function getAllOrdered(): Collection;

    /**
     * Get active branches ordered by order column
     *
     * @return Collection
     */
    public function getActiveOrdered(): Collection;

    /**
     * Find a branch by ID
     *
     * @param int $id
     * @return Branch|null
     */
    public function findById(int $id): ?Branch;

    /**
     * Create a new branch
     *
     * @param array $data
     * @return Branch
     */
    public function create(array $data): Branch;

    /**
     * Update a branch
     *
     * @param Branch $branch
     * @param array $data
     * @return bool
     */
    public function update(Branch $branch, array $data): bool;

    /**
     * Delete a branch
     *
     * @param Branch $branch
     * @return bool
     */
    public function delete(Branch $branch): bool;

    /**
     * Toggle branch active status
     *
     * @param Branch $branch
     * @return bool
     */
    public function toggleStatus(Branch $branch): bool;

    /**
     * Check if branch number exists
     *
     * @param string $branchNumber
     * @param int|null $excludeId
     * @return bool
     */
    public function branchNumberExists(string $branchNumber, ?int $excludeId = null): bool;
}
