@extends('layouts.app')

@section('title', $departemen ? 'Ubah Departemen' : 'Tambah Departemen')

@section('content')
<h3 class="mb-3">{{ $departemen ? 'Ubah Departemen' : 'Tambah Departemen' }}</h3>

<form method="POST"
      action="{{ $departemen ? route('departemen.update', $departemen->id_dept) : route('departemen.store') }}"
      style="max-width:500px">
    @csrf
    @if ($departemen)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nama_dept" class="form-label">Nama Departemen</label>
        <input type="text" id="nama_dept" name="nama_dept" maxlength="50"
               value="{{ old('nama_dept', $departemen->nama_dept ?? '') }}"
               class="form-control @error('nama_dept') is-invalid @enderror">
        @error('nama_dept')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="lokasi" class="form-label">Lokasi (opsional)</label>
        <input type="text" id="lokasi" name="lokasi" maxlength="30"
               value="{{ old('lokasi', $departemen->lokasi ?? '') }}"
               class="form-control @error('lokasi') is-invalid @enderror">
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('departemen') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection