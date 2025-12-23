@extends('layout.app')

@section('title', 'New File')

@section('content')
    <h2>Buat API Baru</h2>

    <form action="{{ route('file.store') }}" method="POST">
        @csrf

        <select name="method" class="btn">
            <option value="GET">GET</option>
            <option value="POST">POST</option>
            <option value="PUT">PUT</option>
            <option value="PATCH">PATCH</option>
            <option value="DELETE">DELETE</option>
        </select>

        <input type="text" name="name" placeholder="Masukkan Nama API" required>

        <button type="submit" class="btn btn-green">▶</button>
    </form>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('characters.index') }}" class="back-link">← Kembali</a>
@endsection
