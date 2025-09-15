<?php

namespace App\Http\Controllers;

use App\Models\DisciplinaryCase;
use App\Models\Student;
use Illuminate\Http\Request;

class DisciplinaryCaseController extends Controller
{
    public function index()
    {
        $cases = DisciplinaryCase::with('student')->get();
        return view('discipline.index', compact('cases'));
    }

    public function create()
    {
        $students = Student::all(); // dropdown for student selection
        return view('discipline.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation'  => 'required|string|max:255',
            'severity'   => 'required|in:Minor,Major',
            'status'     => 'required|in:Under Investigation,Resolved,Hearing Scheduled',
        ]);

        DisciplinaryCase::create($request->all());

        return redirect()->route('discipline.index')
                         ->with('success', 'Disciplinary case created successfully.');
    }

    public function edit(DisciplinaryCase $discipline)
    {
        $students = Student::all();
        return view('discipline.edit', compact('discipline', 'students'));
    }

    public function update(Request $request, DisciplinaryCase $discipline)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation'  => 'required|string|max:255',
            'severity'   => 'required|in:Minor,Major',
            'status'     => 'required|in:Under Investigation,Resolved,Hearing Scheduled',
        ]);

        $discipline->update($request->all());

        return redirect()->route('discipline.index')
                         ->with('success', 'Disciplinary case updated successfully.');
    }

    public function destroy(DisciplinaryCase $discipline)
    {
        $discipline->delete();
        return redirect()->route('discipline.index')
                         ->with('success', 'Disciplinary case deleted successfully.');
    }
}
