<?php

namespace App\Services;

use App\Repositories\Interfaces\CompanySectionRepositoryInterface;
use App\Models\CompanySection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CompanySectionService
{
    /**
     * The company section repository instance
     *
     * @var CompanySectionRepositoryInterface
     */
    protected $companySectionRepository;

    /**
     * Create a new service instance
     *
     * @param CompanySectionRepositoryInterface $companySectionRepository
     */
    public function __construct(CompanySectionRepositoryInterface $companySectionRepository)
    {
        $this->companySectionRepository = $companySectionRepository;
    }

    /**
     * Get all company sections for admin listing
     *
     * @return Collection
     */
    public function getAllCompanySections(): Collection
    {
        return $this->companySectionRepository->getAllOrdered();
    }

    /**
     * Get active company sections for public display
     *
     * @return Collection
     */
    public function getActiveCompanySections(): Collection
    {
        return $this->companySectionRepository->getActiveOrdered();
    }

    /**
     * Find a company section by ID
     *
     * @param int $id
     * @return CompanySection|null
     */
    public function findCompanySection(int $id): ?CompanySection
    {
        return $this->companySectionRepository->findById($id);
    }

    /**
     * Create a new company section with validation
     *
     * @param Request $request
     * @return CompanySection
     * @throws ValidationException
     */
    public function createCompanySection(Request $request): CompanySection
    {
        $validatedData = $this->validateCompanySectionData($request);
        
        return $this->companySectionRepository->create($validatedData);
    }

    /**
     * Update a company section with validation
     *
     * @param Request $request
     * @param CompanySection $companySection
     * @return bool
     * @throws ValidationException
     */
    public function updateCompanySection(Request $request, CompanySection $companySection): bool
    {
        $validatedData = $this->validateCompanySectionData($request);
        
        return $this->companySectionRepository->update($companySection, $validatedData);
    }

    /**
     * Delete a company section
     *
     * @param CompanySection $companySection
     * @return bool
     */
    public function deleteCompanySection(CompanySection $companySection): bool
    {
        return $this->companySectionRepository->delete($companySection);
    }

    /**
     * Toggle company section active status
     *
     * @param CompanySection $companySection
     * @return array
     */
    public function toggleCompanySectionStatus(CompanySection $companySection): array
    {
        $success = $this->companySectionRepository->toggleStatus($companySection);
        
        $message = $companySection->fresh()->is_active 
            ? 'تم تفعيل القسم' 
            : 'تم إلغاء تفعيل القسم';
        
        return [
            'success' => $success,
            'is_active' => $companySection->fresh()->is_active,
            'message' => $message
        ];
    }

    /**
     * Validate company section data
     *
     * @param Request $request
     * @return array
     * @throws ValidationException
     */
    protected function validateCompanySectionData(Request $request): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'contact_number' => 'nullable|string|max:20',
            'whatsapp_phone' => 'nullable|string|max:20',
            'url' => 'nullable|url|max:255',
            'url_button_text' => 'nullable|string|max:50',
            'color' => 'required|string',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ];

        $validatedData = $request->validate($rules);
        
        // Clean empty strings to null for nullable fields
        $nullableFields = ['contact_number', 'whatsapp_phone', 'url', 'url_button_text'];
        foreach ($nullableFields as $field) {
            if (isset($validatedData[$field]) && trim($validatedData[$field]) === '') {
                $validatedData[$field] = null;
            }
        }
        
        return $validatedData;
    }
}
