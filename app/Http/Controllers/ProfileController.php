<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;

class ProfileController extends Controller
{
    public function show()
    {
        $school = SchoolProfile::firstOrFail();
        return view('profile.show', compact('school'));
    }

    public function staff()
    {
        $school = SchoolProfile::first();
        $staff = \App\Models\Staff::where('is_active', true)
            ->orderBy('position', 'asc')
            ->get();
        return view('profile.staff', compact('school', 'staff'));
    }

    public function facilities()
    {
        $school = SchoolProfile::first();
        $galleries = \App\Models\Gallery::where('is_published', true)
            ->where('category', 'fasilitas')
            ->orderBy('order', 'asc')
            ->get();
        return view('profile.facilities', compact('school', 'galleries'));
    }

    public function achievements()
    {
        $school = SchoolProfile::first();
        return view('profile.achievements', compact('school'));
    }
}
