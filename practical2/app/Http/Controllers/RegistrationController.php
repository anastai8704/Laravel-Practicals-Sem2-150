<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // Show registration form
    public function create()
    {
        return view('register');
    }

    // Handle form submission
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        return view('show', [
            'data' => $request->all()
        ]);
    }

    // Show students list
    public function students()
    {
        $students = [
            ['name' => 'Anas', 'email' => 'anas@gmail.com'],
            ['name' => 'Ali', 'email' => 'ali@gmail.com'],
            ['name' => 'Sara', 'email' => 'sara@gmail.com'],
        ];

        return view('students', compact('students'));
    }
}
