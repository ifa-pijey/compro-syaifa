@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Edit FAQ</h2>

    <form action="{{ route('faqs.update', $faq->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Pertanyaan</label>
            <input type="text" name="question" class="form-control" value="{{ old('question', $faq->question) }}">
            @error('question') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Jawaban</label>
            <textarea name="answer" class="form-control">{{ old('answer', $faq->answer) }}</textarea>
            @error('answer') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('faqs.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection