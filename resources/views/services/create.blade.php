@extends('adminlte::page')

@section('title', 'Create Service')

@section('content_header')
<h1>Create Service</h1>
@stop

@section('content')
<form action="{{ route('services.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="title">Judul</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="form-group">
        <label for="short_description">Short Description</label>
        <input type="text" name="short_description" id="short_description" class="form-control" value="{{ old('short_description') }}">
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="form-group">
        <label for="background_image">Background Image</label>
        <input type="file" name="background_image" id="background_image" class="form-control-file">
    </div>

    <div class="form-group">
        <label for="icon">Icon</label>
        <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon') }}">
        <small class="text-muted">Contoh: fa fa-user atau ikon lain</small>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
</form>
@stop