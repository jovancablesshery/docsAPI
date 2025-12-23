@extends('layout.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Notifikasi Error atau Sukses --}}
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <h2>Daftar API</h2>
    <ul>
    @foreach ($characters as $character)
        <li>
            <span>{{ $character->name }}</span>
            <div class="btn-group">
                <a href="{{ route('file.detail', ['name' => $character->name]) }}" class="btn btn-yellow">Edit</a>
                
                {{-- Tombol Hapus (tidak berubah) --}}
                <button type="button" class="btn btn-red" onclick="deleteCharacter({{ $character->id }})">Hapus</button>

                <form id="delete-form-{{ $character->id }}" 
                      action="{{ route('characters.destroy', $character->id) }}" 
                      method="POST" 
                      style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div> 
        </li>
    @endforeach
    </ul>

<script>
    function deleteCharacter(id) {
        if (confirm('Yakin hapus API ini?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>

@endsection 