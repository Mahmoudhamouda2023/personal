<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::latest()->paginate(10);
        return view('dashboard.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('dashboard.educations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'collage' => 'required',
            'degree' => 'required',
            'location' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        Education::create([
            'collage' => $request->collage,
            'degree' => $request->degree,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ]);

        flash()->success('Education created successfully!');
        return redirect()->route('education.index');
    }

    public function edit(Education $education)
    {
        return view('dashboard.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $request->validate([
            'collage' => 'required',
            'degree' => 'required',
            'location' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        $education->update([
            'collage' => $request->collage,
            'degree' => $request->degree,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ]);

        flash()->success('Education updated successfully!');
        return redirect()->route('education.index');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        flash()->warning('Education deleted successfully!');
        return redirect()->route('education.index');
    }
}
