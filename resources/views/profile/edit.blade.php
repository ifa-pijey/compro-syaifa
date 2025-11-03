@extends('adminlte::page')

@section('title', 'Edit Company Profile')

@section('content_header')
<h1>Edit Company Profile</h1>
@stop

@section('content')
<form action="{{ route('profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="company_name" value="{{ $profile->company_name }}" class="form-control">
    </div>
    <div class="form-group">
        <label>About</label>
        <textarea name="about" class="form-control">{{ $profile->about }}</textarea>
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ $profile->address }}</textarea>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ $profile->email }}" class="form-control">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ $profile->phone }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Logo</label>
        <input type="file" name="logo" class="form-control">
        @if($profile->logo)
        <img src="{{ asset('storage/'.$profile->logo) }}" alt="Logo" class="mt-2" width="100">
        @endif
    </div>

    <div class="form-group">
        <label>Background Image</label>
        <input type="file" name="background_image" class="form-control">
        @if($profile->background_image)
        <img src="{{ asset('storage/'.$profile->background_image) }}" alt="Background" class="mt-2" width="150">
        @endif
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>

@stop