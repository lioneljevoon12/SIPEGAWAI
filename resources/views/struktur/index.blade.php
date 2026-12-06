@extends('layouts.app')

@section('title', 'Struktur Organisasi')

@section('content')
<h3 class="mb-3">Struktur Organisasi</h3>

<form method="GET" action="{{ route('struktur') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari nama pegawai atau atasan...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('struktur') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

{{-- Soal 5a: bagan atasan-bawahan --}}
<h5>Bagan atasan dan bawahan</h5>
<div class="card mb-4">
    <div class="card-body">
        @if (empty($anak))
            <span class="text-muted">Tidak ada data.</span>
        @else
            @include('struktur.node', ['anak' => $anak, 'cocok' => $cocok, 'idInduk' => 0])
        @endif
    </div>
</div>

{{-- Soal 5f --}}
<h5>Atasan dengan minimal 3 bawahan</h5>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Atasan</th>
                <th class="text-end">Jumlah Bawahan</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($atasan3 as $a)
            <tr>
                <td>{{ $a->atasan }}</td>
                <td class="text-end">{{ $a->jumlah_bawahan }}</td>
            </tr>
        @empty
            <tr><td colspan="2" class="text-center text-muted">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection