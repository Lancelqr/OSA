@extends('layouts.app')

@section('content')
<h2>Disciplinary Cases</h2>
<a href="{{ route('discipline.create') }}" class="btn btn-primary mb-3">Add Case</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Student</th><th>Violation</th><th>Severity</th><th>Status</th><th>Reported</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cases as $case)
        <tr>
            <td>{{ $case->student->name }}</td>
            <td>{{ $case->violation }}</td>
            <td>{{ $case->severity }}</td>
            <td>{{ $case->status }}</td>
            <td>{{ $case->reported_at }}</td>
            <td>
                <a href="{{ route('discipline.edit', $case->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('discipline.destroy', $case->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
