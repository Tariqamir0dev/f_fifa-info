<?php

namespace App\Services;

use App\Repositories\Interfaces\BranchRepositoryInterface;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BranchService
{
    /**
     * The branch repository instance
     *
     * @var BranchRepositoryInterface
     */
    protected $branchRepository;

    /**
     * Create a new service instance
     *
     * @param BranchRepositoryInterface $branchRepository
     */
    public function __construct(BranchRepositoryInterface $branchRepository)
    {
        $this->branchRepository = $branchRepository;
    }

    /**
     * Get all branches for admin listing
     *
     * @return Collection
     */
    public function getAllBranches(): Collection
    {
        return $this->branchRepository->getAllOrdered();
    }

    /**
     * Get active branches for public display
     *
     * @return Collection
     */
    public function getActiveBranches(): Collection
    {
        return $this->branchRepository->getActiveOrdered();
    }

    /**
     * Find a branch by ID
     *
     * @param int $id
     * @return Branch|null
     */
    public function findBranch(int $id): ?Branch
    {
        return $this->branchRepository->findById($id);
    }

    /**
     * Create a new branch with validation
     *
     * @param Request $request
     * @return Branch
     * @throws ValidationException
     */
    public function createBranch(Request $request): Branch
    {
        $validatedData = $this->validateBranchData($request);
        
        return $this->branchRepository->create($validatedData);
    }

    /**
     * Update a branch with validation
     *
     * @param Request $request
     * @param Branch $branch
     * @return bool
     * @throws ValidationException
     */
    public function updateBranch(Request $request, Branch $branch): bool
    {
        $validatedData = $this->validateBranchData($request, $branch->id);
        
        return $this->branchRepository->update($branch, $validatedData);
    }

    /**
     * Delete a branch
     *
     * @param Branch $branch
     * @return bool
     */
    public function deleteBranch(Branch $branch): bool
    {
        return $this->branchRepository->delete($branch);
    }

    /**
     * Toggle branch active status
     *
     * @param Branch $branch
     * @return array
     */
    public function toggleBranchStatus(Branch $branch): array
    {
        $success = $this->branchRepository->toggleStatus($branch);
        
        return [
            'success' => $success,
            'is_active' => $branch->fresh()->is_active
        ];
    }

    /**
     * Validate branch data
     *
     * @param Request $request
     * @param int|null $excludeId
     * @return array
     * @throws ValidationException
     */
    protected function validateBranchData(Request $request, ?int $excludeId = null): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'branch_number' => 'required|string|max:50',
            'location' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'whatsapp_phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'manager_name' => 'nullable|string|max:255',
            'manager_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ];

        // Add unique validation for branch_number
        if ($excludeId) {
            $rules['branch_number'] .= '|unique:branches,branch_number,' . $excludeId;
        } else {
            $rules['branch_number'] .= '|unique:branches,branch_number';
        }

        $validatedData = $request->validate($rules);
        
        // Clean empty strings to null for nullable fields
        $nullableFields = ['location', 'phone', 'whatsapp_phone', 'email', 'address', 'manager_name', 'manager_phone'];
        foreach ($nullableFields as $field) {
            if (isset($validatedData[$field]) && trim($validatedData[$field]) === '') {
                $validatedData[$field] = null;
            }
        }
        
        return $validatedData;
    }

    /**
     * Check if branch number is available
     *
     * @param string $branchNumber
     * @param int|null $excludeId
     * @return bool
     */
    public function isBranchNumberAvailable(string $branchNumber, ?int $excludeId = null): bool
    {
        return !$this->branchRepository->branchNumberExists($branchNumber, $excludeId);
    }
}
