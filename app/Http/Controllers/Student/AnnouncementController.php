<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('admin')
            ->latest()
            ->paginate(10);

        return view('student.announcements.index', compact('announcements'));
    }
}
