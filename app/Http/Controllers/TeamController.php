<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    // Store team member (Admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // ✅ Storage Facade use karke 'teams' folder mein save
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'feature-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/team'), $filename);
            $validated['image'] = 'team/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Team::create($validated);

        return redirect()->back()->with('success', 'Team member added successfully!');
    }

    // Update team member (Admin)
    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            // ✅ Updated Rule: Allow 'https://...' ya '#' bhi
            'facebook_url' => 'nullable|regex:/^(https?:\/\/.+|#)$/',
            'twitter_url' => 'nullable|regex:/^(https?:\/\/.+|#)$/',
            'instagram_url' => 'nullable|regex:/^(https?:\/\/.+|#)$/',
            'linkedin_url' => 'nullable|regex:/^(https?:\/\/.+|#)$/',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // ✅ Nayi image aayi hai to purani delete karo (Storage se)
        if ($request->hasFile('image')) {
            if ($team->image && Storage::disk('public')->exists($team->image)) {
                Storage::disk('public')->delete($team->image);
            }
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('teams', $imageName, 'public');
            $validated['image'] = $path;
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $team->update($validated);

        return redirect()->back()->with('success', 'Team member updated successfully!');
    }

    // Delete team member (Admin) - AJAX Call
    public function destroy(Team $team)
    {
        // Image delete karo
        if ($team->image && Storage::disk('public')->exists($team->image)) {
            Storage::disk('public')->delete($team->image);
        }

        $team->delete();

        // JSON return karna zaroori hai kyunki JS delete ko handle karega
        return response()->json(['success' => true]);
    }

    // Toggle team member status (Admin) - AJAX Call
    public function toggle(Team $team)
    {
        $team->is_active = !$team->is_active;
        $team->save();

        // JSON return karna zaroori hai
        return response()->json(['success' => true]);
    }

    // Get team member edit data as JSON (Admin) - AJAX Call
    public function editData(Team $team)
    {
        return response()->json($team);
    }
    // Store function validation

}
