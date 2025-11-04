<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index()
    {
        try {
            $materials = Material::with('course.department')->latest()->get();
            $courses = Course::with('department')->get();
            return view('materials.index', compact('materials', 'courses'));
        } catch (\Exception $e) {
            return view('materials.index', [
                'materials' => collect([]),
                'courses' => collect([])
            ]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'course_id' => 'required|exists:courses,id',
            'file' => 'required|mimes:pdf,doc,docx,ppt,pptx|max:10240' // max 10MB
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('materials', 'public');

            Material::create([
                'title' => $validated['title'],
                'course_id' => $validated['course_id'],
                'file_path' => $path,
                'uploaded_by' => session('user', 'System'),
                'uploaded_at' => now()
            ]);

            return redirect()->route('materials.index')->with('success', 'Material uploaded successfully');
        }

        return back()->with('error', 'Please upload a file');
    }

    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        Storage::disk('public')->delete($material->file_path);
        $material->delete();
        
        return redirect()->route('materials.index')->with('success', 'Material deleted successfully');
    }

    public function download($id)
    {
        $material = Material::findOrFail($id);
        return Storage::disk('public')->download($material->file_path);
    }
}
