@extends('layouts.app')

@section('title', 'Pegawai')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data Pegawai</h4>
        <a href="{{ url('/pegawai/create') }}" class="btn btn-primary btn-sm">+ Tambah Pegawai</a>
    </div>
    <p class="text-muted small mt-1">Sumber data: view v_pegawai_dept + self join atasan</p>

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
                <th>Aksi</th>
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
                    <td>
                        <a href="{{ url('/pegawai/' . $p->id_pegawai . '/edit') }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#modalHapus"
                                data-id="{{ $p->id_pegawai }}" data-nama="{{ $p->nama }}">
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Data tidak ditemukan.</td>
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

    {{-- Modal konfirmasi hapus --}}
    <div class="modal fade" id="modalHapus" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formHapus" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Yakin ingin menghapus pegawai <strong id="namaHapus"></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (e) {
        var tombol = e.relatedTarget;
        document.getElementById('namaHapus').textContent = tombol.getAttribute('data-nama');
        document.getElementById('formHapus').action = '{{ url('/pegawai') }}/' + tombol.getAttribute('data-id');
    });
</script>
@endpush