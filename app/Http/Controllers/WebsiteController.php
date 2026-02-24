<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteController extends Controller
{
    // ==========================================
    // SLIDERS
    // ==========================================
    public function slidersIndex()
    {
        $sliders = Slider::orderBy('order', 'asc')->get();
        return view('website.sliders', compact('sliders'));
    }

    public function slidersStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
            'order' => 'required|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = 'storage/' . $request->file('image')->store('sliders', 'public');
        }

        Slider::create([
            'title' => $request->title,
            'image' => $imagePath,
            'order' => $request->order,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return back()->with(successMessage('Slider created successfully.'));
    }

    public function slidersUpdate(Request $request, Slider $slider)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'order' => 'required|integer',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($slider->image && str_starts_with($slider->image, 'storage/')) {
                Storage::disk('public')->delete(substr($slider->image, 8));
            }
            $slider->image = 'storage/' . $request->file('image')->store('sliders', 'public');
        }

        $slider->title = $request->title;
        $slider->order = $request->order;
        $slider->is_active = $request->has('is_active') ? true : false;
        $slider->save();

        return back()->with(successMessage('Slider updated successfully.'));
    }

    public function slidersDestroy(Slider $slider)
    {
        if ($slider->image && str_starts_with($slider->image, 'storage/')) {
            Storage::disk('public')->delete(substr($slider->image, 8));
        }
        $slider->delete();
        return back()->with(deleteMessage('Slider deleted successfully.'));
    }

    // ==========================================
    // NOTICES
    // ==========================================
    public function noticesIndex()
    {
        $notices = Notice::orderBy('created_at', 'desc')->get();
        return view('website.notices', compact('notices'));
    }

    public function noticesStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'pdf_file' => 'nullable|mimes:pdf|max:5120',
        ]);

        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $pdfPath = 'storage/' . $request->file('pdf_file')->store('notices', 'public');
        }

        Notice::create([
            'title' => $request->title,
            'description' => $request->description,
            'pdf_file' => $pdfPath,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return back()->with(successMessage('Notice created successfully.'));
    }

    public function noticesUpdate(Request $request, Notice $notice)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'pdf_file' => 'nullable|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($notice->pdf_file && str_starts_with($notice->pdf_file, 'storage/')) {
                Storage::disk('public')->delete(substr($notice->pdf_file, 8));
            }
            $notice->pdf_file = 'storage/' . $request->file('pdf_file')->store('notices', 'public');
        }

        $notice->title = $request->title;
        $notice->description = $request->description;
        $notice->is_active = $request->has('is_active') ? true : false;
        $notice->save();

        return back()->with(successMessage('Notice updated successfully.'));
    }

    public function noticesDestroy(Notice $notice)
    {
        if ($notice->pdf_file && str_starts_with($notice->pdf_file, 'storage/')) {
            Storage::disk('public')->delete(substr($notice->pdf_file, 8));
        }
        $notice->delete();
        return back()->with(deleteMessage('Notice deleted successfully.'));
    }
}
