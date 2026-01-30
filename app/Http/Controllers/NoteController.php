<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
{
    $student = auth()->user()->student;

    return inertia('Notes/Index', [
        'notes' => $student->notes
    ]);
}
}
