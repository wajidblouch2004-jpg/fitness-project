<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroSlideController extends Controller
{
    // ========================================
    // STORE - Naya slide save karo
    // ========================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subtitle' => 'nullable|string|max:255',
            'title'    => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'btn1_text' => 'nullable|string|max:100',
            'btn1_url'  => 'nullable|string|max:500',
            'btn2_text' => 'nullable|string|max:100',
            'btn2_url'  => 'nullable|string|max:500',
            'image'     => 'required|image|mimes:jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        // Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'hero-' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public', $filename);
            $validated['image'] = $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        HeroSlide::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Slide added successfully!');
    }

    // ========================================
    // UPDATE - Slide edit karo
    // ========================================
    public function update(Request $request, $id)
    {
        $slide = HeroSlide::findOrFail($id);

        $validated = $request->validate([
            'subtitle' => 'nullable|string|max:255',
            'title'    => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'btn1_text' => 'nullable|string|max:100',
            'btn1_url'  => 'nullable|string|max:500',
            'btn2_text' => 'nullable|string|max:100',
            'btn2_url'  => 'nullable|string|max:500',
            'image'     => 'nullable|image|mimes:jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        // Nai image hai toh purani delete karo
        if ($request->hasFile('image')) {
            if ($slide->image) {
                Storage::disk('public')->delete($slide->image);
            }
            $file = $request->file('image');
            $filename = 'hero-' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public', $filename);
            $validated['image'] = $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $slide->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Slide updated successfully!');
    }

    // ========================================
    // DELETE - Slide hatao
    // ========================================
    public function destroy($id)
    {
        $slide = HeroSlide::findOrFail($id);

        if ($slide->image) {
            Storage::disk('public')->delete($slide->image);
        }

        $slide->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Slide deleted successfully!');
    }

    // ========================================
    // TOGGLE - Active/Inactive karo
    // ========================================
    public function toggle($id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->update(['is_active' => !$slide->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $slide->is_active
        ]);
    }

    // ========================================
    // EDIT DATA - Modal ke liye JSON
    // ========================================
    public function editData($id)
    {
        $slide = HeroSlide::findOrFail($id);

        return response()->json([
            'id'          => $slide->id,
            'subtitle'    => $slide->subtitle,
            'title'       => $slide->title,
            'description' => $slide->description,
            'btn1_text'   => $slide->btn1_text,
            'btn1_url'    => $slide->btn1_url,
            'btn2_text'   => $slide->btn2_text,
            'btn2_url'    => $slide->btn2_url,
            'sort_order'  => $slide->sort_order,
            'is_active'   => $slide->is_active,
            'image_url'   => $slide->image_url,
        ]);
    }
}