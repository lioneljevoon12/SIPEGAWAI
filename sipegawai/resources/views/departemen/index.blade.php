@extends('layouts.app')

@section('title', 'Departemen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Departemen</h3>
    <a href="{{ route('departemen.create') }}" class="btn btn-primary">+ Tambah Departemen</a>
</div>

<form method="GET" action="{{ route('departemen') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari nama departemen...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('departemen') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

{{-- Soal 5c --}}
<div class="mb-4">
    <strong>Departemen tanpa pegawai:</strong>
    @forelse ($tanpaPegawai as $d)
        <span class="badge text-bg-warning">{{ $d->nama_dept }}</span>
    @empty
        <span class="text-muted">Semua departemen memiliki pegawai.</span>
    @endforelse
</div>

{{-- Soal 5h + aksi CRUD --}}
<h5>Proyek dan anggaran per departemen</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama Dept</th>
                <th class="text-end">Jumlah Proyek</th>
                <th class="text-end">Total Anggaran</th>
                <th style="width:170px">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($proyekAnggaran as $r)
            <tr>
                <td>{{ $r->nama_dept }}</td>
                <td class="text-end">{{ $r->jumlah_proyek }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($r->total_anggaran) }}</td>
                <td>
                    <a href="{{ route('departemen.edit', $r->id_dept) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                            data-url="{{ route('departemen.destroy', $r->id_dept) }}"
                            data-nama="{{ $r->nama_dept }}">Hapus</button>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Soal 5b --}}
<h5>Statistik gaji per departemen (rata-rata di atas Rp8.000.000)</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nama Dept</th>
                <th class="text-end">Rata-rata Gaji</th>
                <th class="text-end">Gaji Tertinggi</th>
                <th class="text-end">Gaji Terendah</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($statistik as $s)
            <tr>
                <td>{{ $s->nama_dept }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($s->rata_gaji) }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($s->gaji_tertinggi) }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($s->gaji_terendah) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Modal konfirmasi hapus (satu modal dipakai semua baris) --}}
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
                Yakin ingin menghapus departemen <strong id="namaHapus"></strong>?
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
    var modal = document.getElementById('modalHapus');
    modal.addEventListener('show.bs.modal', function (e) {
        var tombol = e.relatedTarget;
        document.getElementById('formHapus').action = tombol.getAttribute('data-url');
        document.getElementById('namaHapus').textContent = tombol.getAttribute('data-nama');
    });
});
</script>
@endsection
