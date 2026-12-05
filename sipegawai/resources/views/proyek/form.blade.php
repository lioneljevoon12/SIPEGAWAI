@extends('layouts.app')

@section('title', $proyek ? 'Ubah Proyek' : 'Tambah Proyek')

@section('content')
<h3 class="mb-3">{{ $proyek ? 'Ubah Proyek' : 'Tambah Proyek' }}</h3>

<form method="POST"
      action="{{ $proyek ? route('proyek.update', $proyek->id_proyek) : route('proyek.store') }}"
      style="max-width:500px">
    @csrf
    @if ($proyek)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nama_proyek" class="form-label">Nama Proyek</label>
        <input type="text" id="nama_proyek" name="nama_proyek" maxlength="50"
               value="{{ old('nama_proyek', $proyek->nama_proyek ?? '') }}"
               class="form-control @error('nama_proyek') is-invalid @enderror">
        @error('nama_proyek')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="anggaran" class="form-label">Anggaran (Rp)</label>
        <input type="number" id="anggaran" name="anggaran" min="0" step="1"
               value="{{ old('anggaran', isset($proyek) ? (int) $proyek->anggaran : '') }}"
               class="form-control @error('anggaran') is-invalid @enderror">
        @error('anggaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="id_dept" class="form-label">Departemen</label>
        <select id="id_dept" name="id_dept" class="form-select @error('id_dept') is-invalid @enderror">
            <option value="">-- Pilih departemen --</option>
            @foreach ($departemen as $d)
                <option value="{{ $d->id_dept }}"
                    @selected(old('id_dept', $proyek->id_dept ?? '') == $d->id_dept)>
                    {{ $d->nama_dept }}
                </option>
            @endforeach
        </select>
        @error('id_dept')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('proyek') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection