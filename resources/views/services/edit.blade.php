@extends('adminlte::page')

@section('title', 'Edit Service')

@section('content_header')
<h1>Edit Service</h1>
@stop

@section('content')
<form action="{{ route('services.update', $service->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $service->title }}">
    </div>

    <div class="form-group">
        <label>Short Description</label>
        <textarea name="short_description" class="form-control">{{ $service->short_description }}</textarea>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="6">{{ $service->description }}</textarea>
    </div>

    <div class="form-group">
        <label>Background Image</label>
        <input type="text" name="background_image" class="form-control" value="{{ $service->background_image }}">
    </div>

    <div class="form-group">
        <label>Icon</label>
        <input type="text" name="icon" class="form-control" value="{{ $service->icon }}">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Back</a>
</form>
@stop