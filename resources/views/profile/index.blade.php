@extends('adminlte::page')

@section('title', 'Company Profile')

@section('content_header')
<h1>Company Profile</h1>
@stop

@section('content')
<a href="{{ route('profile.edit', $profile->id) }}" class="btn btn-primary">Edit Profile</a>

<div class="card mt-3">
    <div class="card-body">
        <p><strong>Company Name:</strong> {{ $profile->company_name }}</p>
        <p><strong>Address:</strong> {{ $profile->address }}</p>
        <p><strong>Email:</strong> {{ $profile->email }}</p>
        <p><strong>Phone:</strong> {{ $profile->phone }}</p>
        <p><strong>About:</strong> {{ $profile->about }}</p>
        <p><strong>Logo:</strong> {{ $profile->logo }}</p>
        <p><strong>Image:</strong> {{ $profile->background_image }}</p>
    </div>
</div>
@stop