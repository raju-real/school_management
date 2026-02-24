<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Slider;
use App\Models\Student;
use App\Models\StudentExam;
use App\Models\StudentResult;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $sliders = cache()->rememberForever('frontend_sliders', function () {
            return Slider::where('is_active', true)->orderBy('order', 'asc')->get();
        });

        $notices = cache()->rememberForever('frontend_notices', function () {
            return Notice::where('is_active', true)->orderBy('created_at', 'desc')->take(10)->get();
        });

        return view('frontend.home', compact('sliders', 'notices'));
    }

    public function notices()
    {
        $notices = cache()->rememberForever('frontend_notices_all', function () {
            return Notice::where('is_active', true)->orderBy('created_at', 'desc')->get();
        });
        
        // Paginating a cached collection is different, so we cache all and let the view loop it or use a simpler cached version.
        // For simplicity and "no db query", we'll just return the full list or let blade handle it.
        return view('frontend.notices', compact('notices'));
    }

    public function searchResult(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
        ]);

        $student = Student::where('student_id', $request->student_id)->first();
        
        if (!$student) {
            return back()->with('error', 'Student not found with this ID.');
        }

        // Fetch published results for this student
        $results = StudentResult::where('is_published', true)
            ->whereHas('studentExam', function($q) use ($student) {
                $q->where('student_id', $student->id);
            })
            ->with(['studentExam.exam', 'studentExam.schoolClass', 'studentExam.marks.subject'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.result', compact('student', 'results'));
    }
}
