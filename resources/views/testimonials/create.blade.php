@extends('adminlte::page')

@section('title', 'Add Testimonial')

@section('content_header')
<h1>Add Testimonial</h1>
@stop

@section('content')
<form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Position (optional)</label>
        <input type="text" name="position" class="form-control">
    </div>

    <div class="form-group">
        <label>Message</label>
        <textarea name="message" class="form-control" rows="4" required></textarea>
    </div>

    <div class="form-group">
        <label>Photo (optional)</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('testimonials.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@stop