<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.pages.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:admin,editor,user',
                'is_active' => 'boolean',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['success' => 'تم إنشاء المستخدم بنجاح', 'user' => $user], 201);
            }

            return redirect()->route('admin.users.index')->with('success', 'تم إنشاء المستخدم بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'خطأ في التحقق من البيانات',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('User creation error: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'حدث خطأ في إنشاء المستخدم',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'حدث خطأ في إنشاء المستخدم');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        if (request()->expectsJson()) {
            return response()->json($user);
        }
        return view('admin.pages.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.pages.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,editor,user',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        if ($request->expectsJson()) {
            return response()->json(['success' => 'تم تحديث المستخدم بنجاح', 'user' => $user]);
        }

        return redirect()->route('admin.users.index')->with('success', 'تم تحديث المستخدم بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // منع حذف المستخدم الحالي
        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'لا يمكن حذف حسابك الخاص'], 403);
        }

        $user->delete();
        return response()->json(['success' => 'تم حذف المستخدم بنجاح']);
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        // منع تعطيل المستخدم الحالي
        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'لا يمكن تعطيل حسابك الخاص'], 403);
        }

        $user->update(['is_active' => !$user->is_active]);
        return response()->json([
            'success' => true, 
            'is_active' => $user->is_active,
            'message' => $user->is_active ? 'تم تفعيل المستخدم' : 'تم تعطيل المستخدم'
        ]);
    }
}