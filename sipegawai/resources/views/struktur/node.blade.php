<ul class="{{ $idInduk === 0 ? 'list-unstyled' : '' }} mb-1">
@foreach ($anak[$idInduk] ?? [] as $n)
    <li class="my-1">
        <span class="{{ isset($cocok[$n->id_pegawai]) ? 'badge text-bg-warning fs-6' : '' }}">
            {{ $n->pegawai }}
        </span>
        @include('struktur.node', ['anak' => $anak, 'cocok' => $cocok, 'idInduk' => $n->id_pegawai])
    </li>
@endforeach
</ul>