@extends('adminlte::page')

@section('title', 'Testimonials')

@section('content_header')
<h1>Testimonials</h1>
@stop

@section('content')
<a href="{{ route('testimonials.create') }}" class="btn btn-primary mb-3">Add Testimonial</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Message</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($testimonials as $testimonial)
        <tr>
            <td>{{ $testimonial->id }}</td>
            <td>{{ $testimonial->name }}</td>
            <td>{{ $testimonial->message }}</td>
            <td>
                @if($testimonial->photo)
                <img src="{{ asset(str_replace('\\','/',$testimonial->photo)) }}" alt="" width="60">
                @endif
            </td>
            <td>
                <a href="{{ route('testimonials.edit', $testimonial->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('testimonials.destroy', $testimonial->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this testimonial?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@stop