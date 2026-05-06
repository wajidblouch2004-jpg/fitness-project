<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        // This method is not used as courses are displayed in the admin panel
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'full_description' => 'required|string',
            'trainer_name' => 'required|string|max:255',
            'trainer_image' => 'nullable|image|max:2048',
            'day' => 'required|string',
            'time' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable'
        ]);

        if ($request->hasFile('trainer_image')) {
            $validated['trainer_image'] = $request->file('trainer_image')->store('courses', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        Course::create($validated);

        return redirect()->back()->with('success', 'Course added successfully!');
    }

    public function editData($id)
    {
        $course = Course::findOrFail($id);
        return response()->json($course);
    }

    public function detail($id)
    {
        $course = Course::findOrFail($id);
        return response()->json($course);
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'full_description' => 'required|string',
            'trainer_name' => 'required|string|max:255',
            'trainer_image' => 'nullable|image|max:2048',
            'day' => 'required|string',
            'time' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable'
        ]);

        if ($request->hasFile('trainer_image')) {
            // Delete old image if exists
            if ($course->trainer_image) {
                Storage::disk('public')->delete($course->trainer_image);
            }
            $validated['trainer_image'] = $request->file('trainer_image')->store('courses', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $course->update($validated);

        return redirect()->back()->with('success', 'Course updated successfully!');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        
        // Delete image if exists
        if ($course->trainer_image) {
            Storage::disk('public')->delete($course->trainer_image);
        }
        
        $course->delete();
        
        return response()->json(['success' => true]);
    }

    public function toggle($id)
    {
        $course = Course::findOrFail($id);
        $course->is_active = !$course->is_active;
        $course->save();
        
        return response()->json(['success' => true]);
    }
}