@extends('layouts.app')

@section('title', 'Tim Proyek')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Tim: {{ $proyek->nama_proyek }}</h3>
    <a href="{{ route('proyek') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

{{-- Tambah anggota --}}
<form method="POST" action="{{ route('proyek.tim.tambah', $proyek->id_proyek) }}" class="row g-2 mb-4">
    @csrf
    <div class="col-md-5">
        <select name="id_pegawai" class="form-select @error('id_pegawai') is-invalid @enderror">
            <option value="">-- Pilih pegawai --</option>
            @foreach ($pilihan as $p)
                <option value="{{ $p->id_pegawai }}" @selected(old('id_pegawai') == $p->id_pegawai)>{{ $p->nama }}</option>
            @endforeach
        </select>
        @error('id_pegawai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <input type="number" name="jam_kerja" min="1" max="1000" placeholder="Jam kerja"
               value="{{ old('jam_kerja') }}"
               class="form-control @error('jam_kerja') is-invalid @enderror">
        @error('jam_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Tambah Anggota</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Jabatan</th>
                <th style="width:220px">Jam Kerja</th>
                <th style="width:100px">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($tim as $t)
            <tr>
                <td>{{ $t->nama }}</td>
                <td>{{ $t->jabatan ?? '-' }}</td>
                <td>
                    <form method="POST" action="{{ route('proyek.tim.ubah', [$proyek->id_proyek, $t->id_pegawai]) }}"
                          class="d-flex gap-2">
                        @csrf
                        @method('PUT')
                        <input type="number" name="jam_kerja" min="1" max="1000" value="{{ $t->jam_kerja }}"
                               class="form-control form-control-sm">
                        <button class="btn btn-sm btn-warning">Simpan</button>
                    </form>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                            data-url="{{ route('proyek.tim.hapus', [$proyek->id_proyek, $t->id_pegawai]) }}"
                            data-nama="{{ $t->nama }}">Hapus</button>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada anggota tim.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapus" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Yakin ingin mengeluarkan <strong id="namaHapus"></strong> dari proyek ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Keluarkan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (e) {
        var t = e.relatedTarget;
        document.getElementById('formHapus').action = t.getAttribute('data-url');
        document.getElementById('namaHapus').textContent = t.getAttribute('data-nama');
    });
});
</script>
@endsection