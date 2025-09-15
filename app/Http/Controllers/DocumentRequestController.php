<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class DocumentRequestController extends Controller
{
    public function index()
    {
        $documents = DocumentRequest::with('student')->get();
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        $students = Student::all(); // for dropdown selection
        return view('documents.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'    => 'required|exists:students,id',
            'document_type' => 'required|string|max:255',
            'status'        => 'required|in:Pending,Processing,Ready',
        ]);

        DocumentRequest::create($request->all());

        return redirect()->route('documents.index')
                         ->with('success', 'Document request created successfully.');
    }

    public function edit(DocumentRequest $document)
    {
        $students = Student::all();
        return view('documents.edit', compact('document', 'students'));
    }

    public function update(Request $request, DocumentRequest $document)
    {
        $request->validate([
            'student_id'    => 'required|exists:students,id',
            'document_type' => 'required|string|max:255',
            'status'        => 'required|in:Pending,Processing,Ready',
        ]);

        $document->update($request->all());

        return redirect()->route('documents.index')
                         ->with('success', 'Document request updated successfully.');
    }

    public function destroy(DocumentRequest $document)
    {
        $document->delete();
        return redirect()->route('documents.index')
                         ->with('success', 'Document request deleted successfully.');
    }
}
