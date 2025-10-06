<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BranchRepositoryInterface;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;

class BranchRepository implements BranchRepositoryInterface
{
    /**
     * Get all branches ordered by order column
     *
     * @return Collection
     */
    public function getAllOrdered(): Collection
    {
        return Branch::ordered()->get();
    }

    /**
     * Get active branches ordered by order column
     *
     * @return Collection
     */
    public function getActiveOrdered(): Collection
    {
        return Branch::active()->ordered()->get();
    }

    /**
     * Find a branch by ID
     *
     * @param int $id
     * @return Branch|null
     */
    public function findById(int $id): ?Branch
    {
        return Branch::find($id);
    }

    /**
     * Create a new branch
     *
     * @param array $data
     * @return Branch
     */
    public function create(array $data): Branch
    {
        return Branch::create($data);
    }

    /**
     * Update a branch
     *
     * @param Branch $branch
     * @param array $data
     * @return bool
     */
    public function update(Branch $branch, array $data): bool
    {
        return $branch->update($data);
    }

    /**
     * Delete a branch
     *
     * @param Branch $branch
     * @return bool
     */
    public function delete(Branch $branch): bool
    {
        return $branch->delete();
    }

    /**
     * Toggle branch active status
     *
     * @param Branch $branch
     * @return bool
     */
    public function toggleStatus(Branch $branch): bool
    {
        return $branch->update(['is_active' => !$branch->is_active]);
    }

    /**
     * Check if branch number exists
     *
     * @param string $branchNumber
     * @param int|null $excludeId
     * @return bool
     */
    public function branchNumberExists(string $branchNumber, ?int $excludeId = null): bool
    {
        $query = Branch::where('branch_number', $branchNumber);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }
}
