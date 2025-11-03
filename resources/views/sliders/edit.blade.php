@extends('adminlte::page')

@section('title', 'Edit Slider')

@section('content_header')
<h1>Edit Slider</h1>
@stop

@section('content')
<form action="{{ route('sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" value="{{ $slider->title }}" class="form-control">
    </div>
    <div class="form-group">
        <label>Subtitle</label>
        <input type="text" name="subtitle" value="{{ $slider->subtitle }}" class="form-control">
    </div>
    <div class="form-group">
        <label>Image</label><br>
        <img src="{{ asset('image/'.$slider->image) }}" width="150">
        <input type="file" name="image" class="form-control">
    </div>
    <button class="btn btn-success">Update</button>
</form>
@stop