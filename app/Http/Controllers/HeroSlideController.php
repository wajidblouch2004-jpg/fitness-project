<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'subtitle'    => 'nullable|string|max:255',
            'title'       => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'btn1_text'   => 'nullable|string|max:100',
            'btn1_url'    => 'nullable|string|max:500',
            'btn2_text'   => 'nullable|string|max:100',
            'btn2_url'    => 'nullable|string|max:500',
            'image'       => 'required|image|mimes:jpeg,png,webp|max:5120',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            if ($file->isValid()) {
                $filename = 'hero-' . time() . '-' . rand(1111, 9999) . '.' . $file->getClientOriginalExtension();
                
                // YEH LINE IMAGE SAVE KARTI HAI
                $file->move(public_path('storage/hero-slides'), $filename);
                
                // DATABASE MEIN YEH PATH JAYEGA
                $imagePath = 'hero-slides/' . $filename;
            }
        }

        HeroSlide::create([
            'subtitle'    => $request->subtitle,
            'title'       => $request->title,
            'description' => $request->description,
            'btn1_text'   => $request->btn1_text,
            'btn1_url'    => $request->btn1_url ?? '#',
            'btn2_text'   => $request->btn2_text,
            'btn2_url'    => $request->btn2_url ?? '#',
            'image'       => $imagePath,
            'sort_order'  => $request->sort_order ?? 0,
            'is_active'   => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('dashboard')->with('success', 'Slide created!');
    }

    public function update(Request $request, $id)
    {
        $slide = HeroSlide::findOrFail($id);

        $request->validate([
            'subtitle'    => 'nullable|string|max:255',
            'title'       => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'btn1_text'   => 'nullable|string|max:100',
            'btn1_url'    => 'nullable|string|max:500',
            'btn2_text'   => 'nullable|string|max:100',
            'btn2_url'    => 'nullable|string|max:500',
            'image'       => 'nullable|image|mimes:jpeg,png,webp|max:5120',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable',
        ]);

        $imagePath = $slide->image;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            if ($file->isValid()) {
                // PURANI IMAGE DELETE KARO
                $oldImage = public_path('storage/' . $slide->image);
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }

                // NAYI IMAGE SAVE KARO
                $filename = 'hero-' . time() . '-' . rand(1111, 9999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/hero-slides'), $filename);
                $imagePath = 'hero-slides/' . $filename;
            }
        }

        $slide->update([
            'subtitle'    => $request->subtitle,
            'title'       => $request->title,
            'description' => $request->description,
            'btn1_text'   => $request->btn1_text,
            'btn1_url'    => $request->btn1_url ?? '#',
            'btn2_text'   => $request->btn2_text,
            'btn2_url'    => $request->btn2_url ?? '#',
            'image'       => $imagePath,
            'sort_order'  => $request->sort_order ?? 0,
            'is_active'   => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('dashboard')->with('success', 'Slide updated!');
    }

    public function destroy($id)
    {
        $slide = HeroSlide::findOrFail($id);
        
        $oldImage = public_path('storage/' . $slide->image);
        if (file_exists($oldImage)) {
            unlink($oldImage);
        }
        
        $slide->delete();
        return redirect()->route('dashboard')->with('success', 'Slide deleted!');
    }

    public function toggle($id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->update(['is_active' => $slide->is_active ? 0 : 1]);
        return response()->json(['success' => true, 'is_active' => $slide->is_active]);
    }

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
            'image_url'   => $slide->image ? asset('storage/' . $slide->image) : null,
        ]);
    }
}