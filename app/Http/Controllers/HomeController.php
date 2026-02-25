<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Staff;
use App\Models\Student;
use App\Models\AcademicCalendar;

class HomeController extends Controller
{
    public function index()
    {
        $school = SchoolProfile::first();
        $news = News::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();
        $announcements = Announcement::where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('starts_at', 'desc')
            ->take(5)
            ->get();
        $galleries = Gallery::where('is_published', true)
            ->orderBy('order', 'asc')
            ->take(12)
            ->get();
        $staff = Staff::where('is_active', true)
            ->take(6)
            ->get();

        return view('home', compact('school', 'news', 'announcements', 'galleries', 'staff'));
    }
}
