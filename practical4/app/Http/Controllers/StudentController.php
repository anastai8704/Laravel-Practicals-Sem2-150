<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    // ✅ Eloquent - Create
    public function store(Request $request)
    {
        Student::create($request->only('name', 'email', 'age'));
        return response()->json(['success' => true]);
    }

    // ✅ Eloquent - Read
    public function fetch()
    {
        return response()->json(Student::latest()->get());
    }

    // ✅ Query Builder - Update (optional)
    public function update(Request $request, $id)
    {
        DB::table('students')->where('id', $id)->update([
            'name'  => $request->name,
            'email' => $request->email,
            'age'   => $request->age,
        ]);

        return response()->json(['success' => true]);
    }

    // ✅ Raw SQL - Delete
    public function destroy($id)
    {
        DB::delete('DELETE FROM students WHERE id = ?', [$id]);
        return response()->json(['success' => true]);
    }
}
