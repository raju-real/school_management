<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::with('schoolClass')->orderBy('class_id', 'asc')->get();
        return view('configuration.sections.index', compact('sections'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('numeric_value', 'asc')->get();
        return view('configuration.sections.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string|max:255',
        ]);

        $unique_id = Str::slug($request->name) . '-' . Str::random(5);

        Section::create([
            'class_id' => $request->class_id,
            'name' => $request->name,
            'unique_id' => $unique_id,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Section created successfully.',
                'redirect' => route('sections.index')
            ]);
        }
        return redirect()->route('sections.index')->with('success', 'Section created successfully.');
    }

    public function edit(Section $section)
    {
        $classes = SchoolClass::orderBy('numeric_value', 'asc')->get();
        return view('configuration.sections.edit', compact('section', 'classes'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string|max:255',
        ]);

        $section->update([
            'class_id' => $request->class_id,
            'name' => $request->name,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Section updated successfully.',
                'redirect' => route('sections.index')
            ]);
        }
        return redirect()->route('sections.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        if ($section->students()->count() > 0) {
            return back()->with('error', 'Cannot delete section. It has related students.');
        }

        $section->delete();
        return back()->with('success', 'Section deleted successfully.');
    }
}
