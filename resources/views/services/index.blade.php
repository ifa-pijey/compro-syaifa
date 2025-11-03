@extends('adminlte::page')

@section('title', 'Services')

@section('content_header')
<h1>Services</h1>
@stop

@section('content')
<a href="{{ route('services.create') }}" class="btn btn-primary mb-3">Add Service</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Short Description</th>
            <th>Description</th>
            <th>Background Image</th>
            <th>Icon</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($services as $service)
        <tr>
            <td>{{ $service->id }}</td>
            <td>{{ $service->title }}</td>
            <td>{{ $service->short_description }}</td>
            <td>{{ $service->description }}</td>
            <td>{{ $service->background_image }}</td>
            <td><i class="{{ $service->icon }}"></i></td>
            <td>
                <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this service?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@stop