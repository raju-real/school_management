<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::orderBy('numeric_value', 'asc')->get();
        return view('configuration.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('configuration.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_value' => 'nullable|integer',
        ]);

        $unique_id = Str::slug($request->name) . '-' . Str::random(5);

        SchoolClass::create([
            'name' => $request->name,
            'numeric_value' => $request->numeric_value,
            'unique_id' => $unique_id,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Class created successfully.',
                'redirect' => route('classes.index')
            ]);
        }

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $class)
    {
        return view('configuration.classes.edit', compact('class'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'numeric_value' => 'nullable|integer',
        ]);

        $class->update([
            'name' => $request->name,
            'numeric_value' => $request->numeric_value,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Class updated successfully.',
                'redirect' => route('classes.index')
            ]);
        }

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->sections()->count() > 0 || $class->subjects()->count() > 0 || $class->students()->count() > 0) {
            return back()->with('error', 'Cannot delete class. It has related sections, subjects, or students.');
        }

        $class->delete();
        return back()->with('success', 'Class deleted successfully.');
    }
}
