<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\Section;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
{
    $query = Student::with('classRoom', 'section');

    if ($request->class_id) {
        $query->where('class_room_id', $request->class_id);
    }

    if ($request->section_id) {
        $query->where('section_id', $request->section_id);
    }

    $students = $query->get();
    $classes = ClassRoom::all();
    $sections = Section::all();

    return view('students.index', compact('students', 'classes', 'sections'));
}

    public function create()
    {
        $classes = ClassRoom::all();
        $sections = Section::all();
        return view('students.create', compact('classes', 'sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'class_room_id' => 'required',
            'section_id' => 'required',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::all();
        $sections = Section::all();
        return view('students.edit', compact('student', 'classes', 'sections'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'class_room_id' => 'required',
            'section_id' => 'required',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
