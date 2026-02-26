<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use App\Models\Application;
class ApplicationController extends Controller
{
   public function store(Request $request)
    {
        $validated = $request->validate([
                        'career_id' => 'required|exists:careers,id', // ✅ new validation

            'job_title' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048', // max 2MB
        ]);
        $resumePath = null;
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) 
                        . '.' . $file->getClientOriginalExtension();
            $resumePath = $file->storeAs('resumes', $filename, 'public');
        }

        $application = Application::create([
            'career_id' =>$validated['career_id'],
            'job_title' => $validated['job_title'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume_path' => $resumePath,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Application submitted successfully.']);
        }

        return redirect()->back()->with('success', 'Application submitted successfully.');
    }
}
