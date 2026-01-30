<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function index()
{
    $classe = auth()->user()->student->classe;

    return inertia('EmploiDuTemps/Index', [
        'emplois' => EmploiDuTemps::where('classe', $classe)->get()
    ]);
}
}
