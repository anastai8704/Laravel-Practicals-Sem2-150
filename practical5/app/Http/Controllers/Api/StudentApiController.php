<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
class StudentApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
    return Student::all();
}

public function store(Request $request) {
    return Student::create($request->all());
}

public function update(Request $request, $id) {
    $student = Student::find($id);
    $student->update($request->all());
    return $student;
}

public function destroy($id) {
    Student::destroy($id);
    return response()->json(['deleted'=>true]);
}}
