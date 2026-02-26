<?php

namespace App\Http\Controllers\Admin;
use App\Models\Career;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::latest()->paginate(10);
        return view('admin.careers.index', compact('careers'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        Career::create($validated);

        return redirect()->route('admin.careers.index')->with('success', 'Career added successfully!');
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        $career->update($validated);

        return redirect()->route('admin.careers.index')->with('success', 'Career updated successfully!');
    }
    public function applicants($id)
{
    $career = Career::with('applications')->findOrFail($id);

    return view('admin.careers.applicants', compact('career'));
}


    public function destroy(Career $career)
    {
        $career->delete();
        return redirect()->route('admin.careers.index')->with('success', 'Career deleted successfully!');
    }
}
