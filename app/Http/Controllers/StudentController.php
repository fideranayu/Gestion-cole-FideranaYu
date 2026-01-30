<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
public function create()
{
    return Inertia::render('Student/Create');
}

public function store(Request $request)
{
    $request->validate([
        'matricule' => 'required|unique:students',
        'classe' => 'required',
        'date_naissance' => 'required|date',
    ]);

    Student::create([
        'user_id' => auth()->id(),
        'matricule' => $request->matricule,
        'classe' => $request->classe,
        'date_naissance' => $request->date_naissance,
    ]);

    return redirect()->route('dashboard');
}

}
