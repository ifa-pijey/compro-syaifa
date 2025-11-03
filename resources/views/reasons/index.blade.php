@extends('adminlte::page')

@section('title', 'Reasons')

@section('content_header')
    <h1>Reasons</h1>
@stop

@section('content')
    <a href="{{ route('reasons.create') }}" class="btn btn-primary mb-3">Add Reason</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reasons as $reason)
                <tr>
                    <td>{{ $reason->id }}</td>
                    <td>{{ $reason->title }}</td>
                    <td>{{ $reason->description }}</td>
                    <td>
                        <a href="{{ route('reasons.edit', $reason->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('reasons.destroy', $reason->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this reason?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop
