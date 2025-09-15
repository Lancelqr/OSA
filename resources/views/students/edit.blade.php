@extends('layouts.app')

@section('content')
<h2>Edit Student</h2>
<form method="POST" action="{{ route('students.update', $student->id) }}">
    @csrf 
    @method('PUT')
    
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" value="{{ $student->course }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Year Level</label>
        <input type="number" name="year_level" value="{{ $student->year_level }}" class="form-control" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
