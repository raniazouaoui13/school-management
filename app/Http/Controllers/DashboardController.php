<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classe; // si tu as une table classes

class DashboardController extends Controller
{
    public function index()
    {
        $studentsCount = Student::count();
        $teachersCount = Teacher::count();
        $classesCount = Classe::count(); // si tu as une table classes

        return view('admin.dashboard', compact(
            'studentsCount',
            'teachersCount',
            'classesCount'
        ));
    }
}
