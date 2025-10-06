<?php

namespace App\Http\Controllers;

use App\Models\content_mangment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContentController extends Controller
{
    //
    public function index()
    {
        $content = content_mangment::orderBy('order', 'asc')->get();
        return view('admin.pages.content.index', compact('content'));
    }
    public function create()
    {
        return view('admin.pages.content.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
            'service1' => 'nullable',
            'service2' => 'nullable',
            'service3' => 'nullable',
            'service4' => 'nullable',
        ]);
        
        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = $image->storeAs('images', $imageName, 'public');
        
        $data = $request->all();
        $data['image'] = $imagePath;
        $data['status'] = $request->input('status', 'draft');
        $data['is_active'] = true;
        $data['type'] = $request->input('type', 'content');
        
        // Set order to be the last
        $maxOrder = content_mangment::max('order') ?? 0;
        $data['order'] = $maxOrder + 1;
        
        $content = content_mangment::create($data);
        return redirect()->route('content.index')->with('success', 'تم إنشاء المحتوى بنجاح');
    }
    public function edit($id)
    {
        $content = content_mangment::find($id);
        return view('admin.pages.content.edit', compact('content'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'service1' => 'nullable',
            'service2' => 'nullable',
            'service3' => 'nullable',
            'service4' => 'nullable',
        ]);

        $content = content_mangment::findOrFail($id);
        
        $data = $request->all();
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            $content->deleteImage();
            
            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('images', $imageName, 'public');
            $data['image'] = $imagePath;
            
            Log::info("Uploaded new image: " . $imagePath);
        } else {
            // Keep existing image if no new image uploaded
            unset($data['image']);
        }

        $content->update($data);
        return redirect()->route('content.index')->with('success', 'تم تحديث المحتوى بنجاح');
    }

    public function show($id)
    {
        $content = content_mangment::findOrFail($id);
        return view('admin.pages.content.show', compact('content'));
    }

    public function destroy($id)
    {
        $content = content_mangment::findOrFail($id);
        
        // Delete the content (image will be deleted automatically via model boot method)
        $content->delete();
        
        return redirect()->route('content.index')->with('success', 'تم حذف المحتوى بنجاح');
    }

    /**
     * Clean up orphaned images (images not referenced in database)
     */
    public function cleanupImages()
    {
        $storagePath = storage_path('app/public/images/');
        $dbImages = content_mangment::pluck('image')->filter()->toArray();
        
        if (!is_dir($storagePath)) {
            return response()->json(['message' => 'Images directory not found'], 404);
        }
        
        $files = glob($storagePath . '*');
        $deletedCount = 0;
        
        foreach ($files as $file) {
            $filename = basename($file);
            $relativePath = 'images/' . $filename;
            
            if (!in_array($relativePath, $dbImages)) {
                try {
                    unlink($file);
                    $deletedCount++;
                    \Log::info("Deleted orphaned image: " . $file);
                } catch (\Exception $e) {
                    \Log::error("Failed to delete orphaned image: " . $e->getMessage());
                }
            }
        }
        
        return response()->json([
            'message' => "تم حذف {$deletedCount} صورة غير مستخدمة",
            'deleted_count' => $deletedCount
        ]);
    }
}
