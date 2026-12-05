@extends('layouts.app')

@section('title', 'Proyek')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Proyek</h3>
    <a href="{{ route('proyek.create') }}" class="btn btn-primary">+ Tambah Proyek</a>
</div>

<form method="GET" action="{{ route('proyek') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari nama proyek atau pegawai...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('proyek') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

{{-- Kelola proyek --}}
<h5>Daftar proyek</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama Proyek</th>
                <th>Departemen</th>
                <th class="text-end">Anggaran</th>
                <th style="width:230px">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($semua as $r)
            <tr>
                <td>{{ $r->nama_proyek }}</td>
                <td>{{ $r->nama_dept ?? '-' }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($r->anggaran) }}</td>
                <td>
                    <a href="{{ route('proyek.tim', $r->id_proyek) }}" class="btn btn-sm btn-info">Tim</a>
                    <a href="{{ route('proyek.edit', $r->id_proyek) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                            data-url="{{ route('proyek.destroy', $r->id_proyek) }}"
                            data-nama="{{ $r->nama_proyek }}">Hapus</button>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Soal 5d --}}
<h5>Jumlah anggota dan total jam per proyek</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nama Proyek</th>
                <th class="text-end">Jumlah Pegawai</th>
                <th class="text-end">Total Jam</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($statistik as $s)
            <tr>
                <td>{{ $s->nama_proyek }}</td>
                <td class="text-end">{{ $s->jumlah_pegawai }}</td>
                <td class="text-end">{{ $s->total_jam }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Soal 5i --}}
<h5>Pegawai yang terlibat di lebih dari 2 proyek</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th class="text-end">Jumlah Proyek</th>
                <th class="text-end">Total Jam</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($banyak as $b)
            <tr>
                <td>{{ $b->nama }}</td>
                <td class="text-end">{{ $b->jumlah_proyek }}</td>
                <td class="text-end">{{ $b->total_jam }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Modal hapus --}}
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
                Yakin ingin menghapus proyek <strong id="namaHapus"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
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