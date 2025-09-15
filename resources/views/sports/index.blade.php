@extends('layouts.app')

@section('content')
<h2>Sports Teams</h2>
<a href="{{ route('sports.create') }}" class="btn btn-primary mb-3">Add Team</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Sport</th>
            <th>Division</th>
            <th>Coach</th>
            <th>Members</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($teams as $team)
        <tr>
            <td>{{ $team->sport }}</td>
            <td>{{ $team->division }}</td>
            <td>{{ $team->coach }}</td>
            <td>{{ $team->members }}</td>
            <td>{{ $team->status }}</td>
            <td>
                <a href="{{ route('sports.edit', $team->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('sports.destroy', $team->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
