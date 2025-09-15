@extends('layouts.app')

@section('content')
<h2>Add Sports Team</h2>
<form method="POST" action="{{ route('sports.store') }}">
    @csrf
    <div class="mb-3">
        <label>Sport</label>
        <input type="text" name="sport" class="form-control">
    </div>
    <div class="mb-3">
        <label>Division</label>
        <input type="text" name="division" class="form-control">
    </div>
    <div class="mb-3">
        <label>Coach</label>
        <input type="text" name="coach" class="form-control">
    </div>
    <div class="mb-3">
        <label>Members</label>
        <input type="number" name="members" class="form-control">
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Active">Active</option>
            <option value="Training">Training</option>
        </select>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
