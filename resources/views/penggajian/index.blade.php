@extends('layouts.app')

@section('title', 'Penggajian')

@section('content')
<h3 class="mb-3">Penggajian</h3>

{{-- Langkah 1: pilih departemen dan persen --}}
<div class="card mb-4">
    <div class="card-header">Kenaikan gaji per departemen</div>
    <div class="card-body">
        <form method="GET" action="{{ route('penggajian') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="id_dept">Departemen</label>
                <select name="id_dept" id="id_dept" class="form-select" required>
                    <option value="">-- Pilih departemen --</option>
                    @foreach ($departemen as $d)
                        <option value="{{ $d->id_dept }}" @selected((string) $idDept === (string) $d->id_dept)>{{ $d->nama_dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="persen">Kenaikan (%)</label>
                <input type="number" step="0.01" min="0.01" max="100" name="persen" id="persen"
                       value="{{ $persen }}" class="form-control" required>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Lihat Pratinjau</button>
            </div>
        </form>
    </div>
</div>

{{-- Langkah 2: pratinjau lalu konfirmasi --}}
@if ($pratinjau !== null)
    <h5>Pratinjau kenaikan {{ $persen + 0 }}%</h5>
    <div class="table-responsive mb-3">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th class="text-end">Gaji Lama</th>
                    <th class="text-end">Gaji Baru</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pratinjau as $r)
                <tr>
                    <td>{{ $r->nama }}</td>
                    <td>{{ $r->jabatan }}</td>
                    <td class="text-end">{{ \App\Helpers\Format::rupiah($r->gaji_lama) }}</td>
                    <td class="text-end">{{ \App\Helpers\Format::rupiah($r->gaji_baru) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Departemen ini belum memiliki pegawai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if (count($pratinjau) > 0)
        <button type="button" class="btn btn-danger mb-4" data-bs-toggle="modal" data-bs-target="#modalNaik">
            Terapkan Kenaikan
        </button>
    @endif
@endif

{{-- Soal 5j --}}
<h5>Anomali gaji: pegawai bergaji lebih besar dari atasan</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Pegawai</th>
                <th class="text-end">Gaji Pegawai</th>
                <th>Atasan</th>
                <th class="text-end">Gaji Atasan</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($anomali as $r)
            <tr>
                <td>{{ $r->pegawai }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($r->gaji_pegawai) }}</td>
                <td>{{ $r->atasan }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($r->gaji_atasan) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada anomali gaji.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Daftar gaji terkini dari view v_pegawai_dept --}}
<h5>Daftar gaji terkini</h5>
<form method="GET" action="{{ route('penggajian') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari nama, jabatan, atau departemen...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('penggajian') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr><th>Nama</th><th>Jabatan</th><th>Departemen</th><th class="text-end">Gaji</th></tr>
        </thead>
        <tbody>
        @forelse ($pegawai as $r)
            <tr>
                <td>{{ $r->nama }}</td>
                <td>{{ $r->jabatan }}</td>
                <td>{{ $r->nama_dept }}</td>
                <td class="text-end">{{ \App\Helpers\Format::rupiah($r->gaji) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@if ($pratinjau !== null && count($pratinjau) > 0)
<div class="modal fade" id="modalNaik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('penggajian.terapkan') }}" class="modal-content">
            @csrf
            <input type="hidden" name="id_dept" value="{{ $idDept }}">
            <input type="hidden" name="persen" value="{{ $persen }}">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Kenaikan Gaji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Gaji <strong>{{ count($pratinjau) }} pegawai</strong> akan dinaikkan
                <strong>{{ $persen + 0 }}%</strong>. Proses ini langsung mengubah data dan tidak bisa dibatalkan. Lanjutkan?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Naikkan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
