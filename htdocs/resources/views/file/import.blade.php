@extends('layout.app')

@section('title', 'Import File')

@section('content')
    <h2>Import JSON</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="json_file" accept=".json" required>
        <button type="submit" class="btn btn-yellow">Upload</button>
    </form>

    <a href="{{ route('characters.index') }}" class="back-link">← Kembali</a>
@endsection