<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SiPegawai') - SiPegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/pegawai') }}">SiPegawai</a>
            <span class="navbar-text small">Staf SDM</span>
        </div>
    </nav>

    @php
        $menu = [
            ['Struktur Organisasi', 'struktur'],
            ['Pegawai', 'pegawai'],
            ['Departemen', 'departemen'],
            ['Proyek', 'proyek'],
            ['Penggajian', 'penggajian'],
        ];
    @endphp

    <div class="container-fluid">
        <div class="row">

            <div class="col-md-2 sidebar p-0">
                <div class="list-group list-group-flush">
                    @foreach ($menu as [$label, $path])
                        <a href="{{ url($path) }}"
                           class="list-group-item list-group-item-action {{ request()->is($path . '*') ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <main class="col-md-10 p-4">

                @if (session('sukses'))
                    <div class="alert alert-success">{{ session('sukses') }}</div>
                @endif

                @if (session('galat'))
                    <div class="alert alert-danger">{{ session('galat') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>