<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::with('classRoom')->get();
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        $classes = ClassRoom::all();
        return view('sections.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'class_room_id' => 'required'
        ]);

        Section::create($request->only('name', 'class_room_id'));
        return redirect()->route('sections.index')->with('success', 'Section created successfully!');
    }

    public function edit(Section $section)
    {
        $classes = ClassRoom::all();
        return view('sections.edit', compact('section', 'classes'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'name' => 'required',
            'class_room_id' => 'required'
        ]);

        $section->update($request->only('name', 'class_room_id'));
        return redirect()->route('sections.index')->with('success', 'Section updated successfully!');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')->with('success', 'Section deleted successfully!');
    }
}
