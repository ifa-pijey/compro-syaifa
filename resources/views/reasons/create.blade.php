@extends('adminlte::page')

@section('title', 'Add Reason')

@section('content_header')
<h1>Add Reason</h1>
@stop

@section('content')
<form action="{{ route('reasons.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('reasons.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@stop