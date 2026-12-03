@extends('layouts.app')

@section('title', 'Pegawai')

@section('content')
    <h4>Data Pegawai</h4>
    <p class="text-muted small">Sumber data: view v_pegawai_dept + self join atasan</p>

    <form method="GET" action="{{ url('/pegawai') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama atau jabatan...">
        </div>
        <div class="col-md-3">
            <select name="dept" class="form-select">
                <option value="">Semua departemen</option>
                @foreach ($departemen as $d)
                    <option value="{{ $d->nama_dept }}" {{ $dept === $d->nama_dept ? 'selected' : '' }}>
                        {{ $d->nama_dept }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ url('/pegawai') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <table class="table table-bordered table-striped table-sm bg-white">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th>Atasan</th>
                <th class="text-end">Gaji</th>
                <th>Proyek</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pegawai as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->nama_dept }}</td>
                    <td>{{ $p->atasan }}</td>
                    <td class="text-end {{ $p->gaji_lebih_besar ? 'table-danger' : '' }}">
                        {{ \App\Helpers\Format::rupiah($p->gaji) }}
                    </td>
                    <td class="{{ $p->jumlah_proyek == 0 ? 'table-warning' : '' }}">
                        {{ $p->jumlah_proyek == 0 ? 'tanpa proyek' : $p->jumlah_proyek }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="small text-muted">
        Merah: gaji lebih besar dari atasan langsung. Oranye: belum ditugaskan ke proyek.
    </p>

    @if ($jumlahHalaman > 1)
        <nav>
            <ul class="pagination pagination-sm">
                @for ($i = 1; $i <= $jumlahHalaman; $i++)
                    <li class="page-item {{ $i == $halaman ? 'active' : '' }}">
                        <a class="page-link"
                           href="{{ url('/pegawai') . '?' . http_build_query(array_merge(request()->query(), ['halaman' => $i])) }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor
            </ul>
        </nav>
    @endif
@endsection