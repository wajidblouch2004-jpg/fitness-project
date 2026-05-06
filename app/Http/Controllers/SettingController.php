<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function updateAbout(Request $request)
    {
        $fields = [
            'about_title',
            'about_heading',
            'about_description',
            'about_mission',
            'about_vision',
            'about_goal',
            'about_phone'
        ];

        foreach ($fields as $field) {
            Setting::setValue($field, $request->input($field, ''), 'about');
        }

        if ($request->hasFile('about_image')) {
            $file = $request->file('about_image');
            $filename = 'about-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/about'), $filename);
            Setting::setValue('about_image', 'about/' . $filename, 'about');
        }

        return back()->with('success', 'About page updated!');
    }
    public function updateGoal(Request $request)
    {
        $fields = [
            'goal_title',
            'goal_heading',
            'goal_item1_title',
            'goal_item1_desc',
            'goal_item2_title',
            'goal_item2_desc'
        ];

        foreach ($fields as $field) {
            Setting::setValue($field, $request->input($field, ''), 'goal');
        }

        if ($request->hasFile('goal_image')) {
            $file = $request->file('goal_image');
            $filename = 'goal-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/goal'), $filename);
            Setting::setValue('goal_image', 'goal/' . $filename, 'goal');
        }

        return back()->with('success', 'Fitness Goal updated!');
    }
    
}
