<?php

namespace App\Http\Controllers;

use App\Models\SocialMedia;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $socialMedia = SocialMedia::ordered()->get();
        return view('admin.pages.social-media.index', compact('socialMedia'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.social-media.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|in:Facebook,Instagram,Twitter,LinkedIn,Snapchat,TikTok,YouTube,Pinterest,WhatsApp,Telegram,Threads,Reddit',
            'url' => 'required|url',
            'color' => 'required|string',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        SocialMedia::create($request->all());
        return redirect()->route('social-media.index')->with('success', 'تم إضافة منصة التواصل بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(SocialMedia $socialMedia)
    {
        return view('admin.pages.social-media.show', compact('socialMedia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SocialMedia $socialMedia)
    {
        return view('admin.pages.social-media.edit', compact('socialMedia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SocialMedia $socialMedia)
    {
        $request->validate([
            'name' => 'required|in:Facebook,Instagram,Twitter,LinkedIn,Snapchat,TikTok,YouTube,Pinterest,WhatsApp,Telegram,Threads,Reddit',
            'url' => 'required|url',
            'color' => 'required|string',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        $socialMedia->update($request->all());
        return redirect()->route('social-media.index')->with('success', 'تم تحديث منصة التواصل بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SocialMedia $socialMedia)
    {
        $socialMedia->delete();
        return redirect()->route('social-media.index')->with('success', 'تم حذف منصة التواصل بنجاح');
    }

    /**
     * Toggle active status
     */
    public function toggleStatus(SocialMedia $socialMedia)
    {
        $socialMedia->update(['is_active' => !$socialMedia->is_active]);
        return response()->json(['success' => true, 'is_active' => $socialMedia->is_active]);
    }
}
