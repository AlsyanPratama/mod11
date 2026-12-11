@extends('layouts.app')

@section('title', 'login')

@section('content')
    <h1>fsociety</h1>
    <div class="sub">Identify yourself<span class="cursor"></span></div>

    <form action="{{ route('simpan') }}" method="POST">
        @csrf

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" placeholder="Elliot Alderson" value="{{ old('nama') }}" autocomplete="off">
        @error('nama') <div class="error">[!] {{ $message }}</div> @enderror

        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" placeholder="1301234567" value="{{ old('nim') }}" autocomplete="off">
        @error('nim') <div class="error">[!] {{ $message }}</div> @enderror

        <button type="submit" class="btn" onclick="this.textContent='[ EXECUTING... ]'">[ EXECUTE ]</button>
    </form>
@endsection