<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name'      => 'required|string|max:255',
        'surname'   => 'required|string|max:255',
        'email'     => 'required|email|unique:teachers',
        'phone'     => 'nullable|string|max:50',
        'subject'   => 'nullable|string|max:255',
        'class'     => 'nullable|string|max:255', // 👉 ajout correct
    ]);

    Teacher::create($request->all());

    return redirect()->route('teachers.index')
        ->with('success', 'Enseignant ajouté avec succès');
}


    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email',
            'class'      => 'required'
        ]);

        $teacher->update([
            'name'      => $request->first_name,
            'surname'   => $request->last_name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'subject'   => $request->subject,
            'class'     => $request->class,
        ]);

        return redirect()->route('teachers.index')
            ->with('success', 'Enseignant mis à jour avec succès');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Enseignant supprimé avec succès');
    }
}
