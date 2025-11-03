@extends('adminlte::page')

@section('title', 'Edit Testimonial')

@section('content_header')
<h1>Edit Testimonial</h1>
@stop

@section('content')
<form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $testimonial->name }}" required>
    </div>

    <div class="form-group">
        <label>Message</label>
        <textarea name="message" class="form-control" rows="4" required>{{ $testimonial->message }}</textarea>
    </div>

    <div class="form-group">
        <label>Photo (optional)</label><br>
        @if($testimonial->photo)
        <img src="{{ asset('storage/'.$testimonial->photo) }}" alt="" width="60"><br><br>
        @endif
        <input type="file" name="photo" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('testimonials.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@stop