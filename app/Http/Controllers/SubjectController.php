<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('schoolClass')->orderBy('class_id', 'asc')->get();
        return view('configuration.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('numeric_value', 'asc')->get();
        return view('configuration.subjects.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_code' => 'nullable|string|max:255',
            'subject_name' => 'required|string|max:255',
            'full_marks' => 'required|integer',
            'theory_marks' => 'required|integer',
            'incourse_marks' => 'required|integer',
            'type' => 'required|in:compulsory,optional',
        ]);

        Subject::create($request->all());

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Subject created successfully.',
                'redirect' => route('subjects.index')
            ]);
        }
        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        $classes = SchoolClass::orderBy('numeric_value', 'asc')->get();
        return view('configuration.subjects.edit', compact('subject', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_code' => 'nullable|string|max:255',
            'subject_name' => 'required|string|max:255',
            'full_marks' => 'required|integer',
            'theory_marks' => 'required|integer',
            'incourse_marks' => 'required|integer',
            'type' => 'required|in:compulsory,optional',
        ]);

        $subject->update($request->all());

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Subject updated successfully.',
                'redirect' => route('subjects.index')
            ]);
        }
        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return back()->with('success', 'Subject deleted successfully.');
    }
}
