@extends('layouts.app')

@section('content')
<h2>Organizations</h2>
<a href="{{ route('organizations.create') }}" class="btn btn-primary mb-3">Add Organization</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th><th>Category</th><th>Members</th><th>Status</th><th>Officers</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($organizations as $org)
        <tr>
            <td>{{ $org->name }}</td>
            <td>{{ $org->category }}</td>
            <td>{{ $org->members }}</td>
            <td>{{ $org->status }}</td>
            <td>{{ $org->officers }}</td>
            <td>
                <a href="{{ route('organizations.edit', $org->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('organizations.destroy', $org->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
