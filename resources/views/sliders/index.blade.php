@extends('adminlte::page')

@section('title', 'Sliders')

@section('content_header')
<h1>Sliders</h1>
@stop

@section('content')
<a href="{{ route('sliders.create') }}" class="btn btn-primary mb-3">+ Tambah Slider</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Image</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sliders as $slider)
        <tr>
            <td>{{ $slider->id }}</td>
            <td>{{ $slider->title }}</td>
            <td>{{ $slider->subtitle }}</td>
            <td>
                @if($slider->image)
                <img src="{{ asset(str_replace('\\','/',$slider->image)) }}" alt="" width="150">
                @endif
            </td>
            <td>
                <a href="{{ route('sliders.edit', $slider->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('sliders.destroy', $slider->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@stop