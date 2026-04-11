<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Jobs\SendStudentEmailJob;

class StudentController extends Controller
{
    public function create()
    {
        return view('upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'profile_image' => 'required|image',
            'document' => 'required|mimes:pdf,doc,docx'
        ]);

        $imagePath = $request->file('profile_image')->store('images', 'public');
        $docPath = $request->file('document')->store('documents', 'public');

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'profile_image' => $imagePath,
            'document' => $docPath,
            'is_active' => 1
        ]);

        SendStudentEmailJob::dispatch($student);

        return redirect('/students');
    }

    public function index()
    {
        $students = Student::all();
        return view('students', compact('students'));
    }
}