<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Services\BranchService;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    /**
     * The branch service instance
     *
     * @var BranchService
     */
    protected $branchService;

    /**
     * Create a new controller instance
     *
     * @param BranchService $branchService
     */
    public function __construct(BranchService $branchService)
    {
        $this->branchService = $branchService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $branches = $this->branchService->getAllBranches();
        return view('admin.pages.branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.pages.branches.create');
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
            $this->branchService->createBranch($request);
            return redirect()->route('branches.index')->with('success', 'تم إضافة الفرع بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param Branch $branch
     * @return \Illuminate\View\View
     */
    public function show(Branch $branch)
    {
        return view('admin.pages.branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Branch $branch
     * @return \Illuminate\View\View
     */
    public function edit(Branch $branch)
    {
        return view('admin.pages.branches.edit', compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Branch $branch
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Branch $branch)
    {
        try {
            $this->branchService->updateBranch($request, $branch);
            return redirect()->route('branches.index')->with('success', 'تم تحديث الفرع بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Branch $branch
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Branch $branch)
    {
        $this->branchService->deleteBranch($branch);
        return redirect()->route('branches.index')->with('success', 'تم حذف الفرع بنجاح');
    }

    /**
     * Toggle active status
     *
     * @param Branch $branch
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleStatus(Branch $branch)
    {
        $result = $this->branchService->toggleBranchStatus($branch);
        return response()->json($result);
    }
}
