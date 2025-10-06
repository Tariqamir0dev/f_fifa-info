<?php

namespace App\Http\Controllers;

use App\Models\CompanySection;
use App\Services\CompanySectionService;
use Illuminate\Http\Request;

class CompanySectionController extends Controller
{
    /**
     * The company section service instance
     *
     * @var CompanySectionService
     */
    protected $companySectionService;

    /**
     * Create a new controller instance
     *
     * @param CompanySectionService $companySectionService
     */
    public function __construct(CompanySectionService $companySectionService)
    {
        $this->companySectionService = $companySectionService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $companySections = $this->companySectionService->getAllCompanySections();
        return view('admin.pages.company-sections.index', compact('companySections'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.pages.company-sections.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $this->companySectionService->createCompanySection($request);
            return redirect()->route('company-sections.index')->with('success', 'تم إضافة قسم الشركة بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param CompanySection $companySection
     * @return \Illuminate\View\View
     */
    public function show(CompanySection $companySection)
    {
        return view('admin.pages.company-sections.show', compact('companySection'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param CompanySection $companySection
     * @return \Illuminate\View\View
     */
    public function edit(CompanySection $companySection)
    {
        return view('admin.pages.company-sections.edit', compact('companySection'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param CompanySection $companySection
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, CompanySection $companySection)
    {
        try {
            $this->companySectionService->updateCompanySection($request, $companySection);
            return redirect()->route('company-sections.index')->with('success', 'تم تحديث قسم الشركة بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param CompanySection $companySection
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(CompanySection $companySection)
    {
        $this->companySectionService->deleteCompanySection($companySection);
        return redirect()->route('company-sections.index')->with('success', 'تم حذف قسم الشركة بنجاح');
    }

    /**
     * Toggle the status of the specified resource.
     *
     * @param Request $request
     * @param CompanySection $companySection
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleStatus(Request $request, CompanySection $companySection)
    {
        $result = $this->companySectionService->toggleCompanySectionStatus($companySection);
        return response()->json($result);
    }
}
