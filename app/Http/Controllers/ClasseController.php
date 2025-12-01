<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
    {
        $classes = Classe::orderBy('name')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Classe::create([
            'name' => $request->name,
            'teacher_id' => null
        ]);

        return redirect()->route('classes.index')->with('success', 'Classe créée avec succès !');
    }

    public function edit(Classe $class)
    {
        return view('admin.classes.edit', ['class' => $class]);
    }

    public function update(Request $request, Classe $class)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $class->update([
            'name' => $request->name
        ]);

        return redirect()->route('classes.index')->with('success', 'Classe mise à jour !');
    }

    public function destroy(Classe $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Classe supprimée !');
    }
}
