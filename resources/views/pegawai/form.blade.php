@extends('layouts.app')

@section('title', $pegawai ? 'Ubah Pegawai' : 'Tambah Pegawai')

@section('content')
    <h4>{{ $pegawai ? 'Ubah Pegawai' : 'Tambah Pegawai' }}</h4>

    <form method="POST"
          action="{{ $pegawai ? url('/pegawai/' . $pegawai->id_pegawai) : url('/pegawai') }}"
          class="mt-3" style="max-width: 600px;">
        @csrf
        @if ($pegawai)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control"
                   value="{{ old('nama', $pegawai->nama ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-control"
                   value="{{ old('jabatan', $pegawai->jabatan ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Gaji (Rp)</label>
            <input type="number" name="gaji" min="0" step="any" class="form-control"
                   value="{{ old('gaji', isset($pegawai) ? (int) $pegawai->gaji : '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Departemen</label>
            <select name="id_dept" class="form-select">
                <option value="">-- Pilih departemen --</option>
                @foreach ($departemen as $d)
                    <option value="{{ $d->id_dept }}"
                        {{ old('id_dept', $pegawai->id_dept ?? '') == $d->id_dept ? 'selected' : '' }}>
                        {{ $d->nama_dept }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Atasan</label>
            <select name="id_atasan" class="form-select">
                <option value="">-- Tanpa atasan --</option>
                @foreach ($atasan as $a)
                    <option value="{{ $a->id_pegawai }}"
                        {{ old('id_atasan', $pegawai->id_atasan ?? '') == $a->id_pegawai ? 'selected' : '' }}>
                        {{ $a->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ url('/pegawai') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection