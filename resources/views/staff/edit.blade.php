@extends('layouts.app')

@section('content')
<h2>Edit Staff</h2>
<form method="POST" action="{{ route('staff.update', $staff->id) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label>Name</label><input type="text" name="name" value="{{ $staff->name }}" class="form-control"></div>
    <div class="mb-3"><label>Position</label><input type="text" name="position" value="{{ $staff->position }}" class="form-control"></div>
    <div class="mb-3"><label>Department</label><input type="text" name="department" value="{{ $staff->department }}" class="form-control"></div>
    <div class="mb-3"><label>Email</label><input type="email" name="email" value="{{ $staff->email }}" class="form-control"></div>
    <div class="mb-3"><label>Phone</label><input type="text" name="phone" value="{{ $staff->phone }}" class="form-control"></div>
    <div class="mb-3"><label>Role</label><input type="text" name="role" value="{{ $staff->role }}" class="form-control"></div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
