@extends('adminlte::page')

@section('title', 'Edit Reason')

@section('content_header')
<h1>Edit Reason</h1>
@stop

@section('content')
<form action="{{ route('reasons.update', $reason->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" class="form-control" value="{{ $reason->title }}" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" class="form-control" rows="4" required>{{ $reason->description }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('reasons.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@stop