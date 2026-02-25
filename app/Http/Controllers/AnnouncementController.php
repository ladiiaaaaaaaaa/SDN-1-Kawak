<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AcademicCalendar;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::where('is_active', true)
            ->orderBy('starts_at', 'desc')
            ->paginate(15);
        return view('announcements.index', compact('announcements'));
    }

    public function calendar()
    {
        $academicYear = request('year', date('Y') . '/' . (date('Y') + 1));
        $events = AcademicCalendar::where('academic_year', $academicYear)
            ->orderBy('date', 'asc')
            ->get();
        return view('announcements.calendar', compact('events', 'academicYear'));
    }
}
