@extends('layouts.app')

@section('content')
<h2>Document Requests</h2>
<a href="{{ route('documents.create') }}" class="btn btn-primary mb-3">New Request</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Student</th><th>Document</th><th>Status</th><th>Submitted</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($documents as $doc)
        <tr>
            <td>{{ $doc->student->name }}</td>
            <td>{{ $doc->document_type }}</td>
            <td>{{ $doc->status }}</td>
            <td>{{ $doc->submitted_at }}</td>
            <td>
                <a href="{{ route('documents.edit', $doc->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
