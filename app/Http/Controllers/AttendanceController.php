<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('student')->get();
        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $students = Student::all();
        return view('attendances.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'date'       => 'required|date',
            'present'    => 'required'
        ]);

        Attendance::create($request->all());
        return redirect()->route('attendances.index')->with('success','Attendance recorded successfully');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success','Attendance deleted successfully');
    }
}
