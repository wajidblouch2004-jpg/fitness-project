<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeatureController extends Controller
{
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        'sort_order' => 'nullable|integer|min:0',
        'is_active' => 'nullable|boolean',
    ]);

    // ✅ Direct public/storage/features mein save
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = 'feature-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('storage/features'), $filename);
        $validated['image'] = 'features/' . $filename;
    }

    $validated['is_active'] = $request->has('is_active') ? 1 : 0;

    Feature::create($validated);

    return redirect()->back()->with('success', 'Feature added successfully!');
}    // Edit data fetch karo (AJAX ke liye)
    public function editData(Feature $feature)
    {
        return response()->json($feature);
    }

    // Update feature
    public function update(Request $request, Feature $feature)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // ✅ Nayi image aayi hai?
        if ($request->hasFile('image')) {
            // Purani image delete karo
            if ($feature->image) {
                Storage::disk('public')->delete($feature->image);
            }
            $validated['image'] = $request->file('image')->store('features', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $feature->update($validated);

        return redirect()->back()->with('success', 'Feature updated successfully!');
    }

    // Delete feature
    public function destroy(Feature $feature)
    {
        if ($feature->image) {
            Storage::disk('public')->delete($feature->image);
        }
        $feature->delete();
        return response()->json(['success' => true]);
    }

    // Toggle status
    public function toggle(Feature $feature)
    {
        $feature->is_active = !$feature->is_active;
        $feature->save();
        return response()->json(['success' => true]);
    }
}