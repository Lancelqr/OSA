@extends('layouts.app')

@section('content')
<h2>Publications</h2>
<a href="{{ route('publications.create') }}" class="btn btn-primary mb-3">Add Publication</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th><th>Description</th><th>Published</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($publications as $pub)
        <tr>
            <td>{{ $pub->title }}</td>
            <td>{{ $pub->description }}</td>
            <td>{{ $pub->published_at }}</td>
            <td>
                <a href="{{ route('publications.edit', $pub->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('publications.destroy', $pub->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
