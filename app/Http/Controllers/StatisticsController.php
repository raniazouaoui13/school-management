<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classe;

class StatisticsController extends Controller
{
    public function index()
    {
        // Compter automatiquement depuis la BD
        $studentsCount = Student::count();
        $teachersCount = Teacher::count();
        $classesCount = Classe::count();

        return view('admin.statistics', compact(
            'studentsCount',
            'teachersCount',
            'classesCount'
        ));
    }
}
