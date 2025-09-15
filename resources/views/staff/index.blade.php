@extends('layouts.app')

@section('content')
<h2>Staff Directory</h2>
<a href="{{ route('staff.create') }}" class="btn btn-primary mb-3">Add Staff</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Position</th>
            <th>Department</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($staff as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->position }}</td>
            <td>{{ $s->department }}</td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->phone }}</td>
            <td>{{ $s->role }}</td>
            <td>
                <a href="{{ route('staff.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('staff.destroy', $s->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
