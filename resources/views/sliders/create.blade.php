@extends('adminlte::page')

@section('title', 'Tambah Slider')

@section('content_header')
<h1>Tambah Slider</h1>
@stop

@section('content')
<form action="{{ route('sliders.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>
    <div class="form-group">
        <label>Subtitle</label>
        <input type="text" name="subtitle" class="form-control">
    </div>
    <div class="form-group">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@stop