<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classe;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Liste des élèves
    public function index()
    {
        $students = Student::with('class')->orderBy('last_name')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $classes = \App\Models\Classe::all();
        return view('admin.students.create', compact('classes'));
    }


    // Enregistrer un nouvel élève
    public function store(Request $request)
{
    $request->validate([
        'first_name' => 'required|string|max:100',
        'last_name'  => 'required|string|max:100',
        'email'      => 'required|email|unique:students',
        'birth_date' => 'required|date',
        'gender'     => 'required',
        'phone'      => 'nullable|string|max:50',
        'class_id'   => 'required|exists:classes,id',
    ]);

    Student::create([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'gender'     => $request->gender,
        'birth_date' => $request->birth_date,
        'class_id'   => $request->class_id,
    ]);

    return redirect()->route('students.index')
        ->with('success', 'Élève ajouté avec succès.');
}


    // Formulaire d'édition
    public function edit(Student $student)
    {
        $classes = Classe::orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    // Mettre à jour un élève
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:students,email,' . $student->id,
            'birth_date' => 'required|date',
            'gender'     => 'required',
            'phone'      => 'nullable|string|max:50',
            'class_id'   => 'required|exists:classes,id',
        ]);

        $student->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'birth_date' => $request->birth_date,
            'gender'     => $request->gender,
            'phone'      => $request->phone,
            'class_id'   => $request->class_id,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Élève mis à jour avec succès.');
    }

    // Supprimer un élève
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Élève supprimé avec succès.');
    }
}
