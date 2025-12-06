<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hal Mahasiswa USM</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-2">

     {{-- NAVBAR --}}
    <nav class="navbar navbar-expand navbar-dark bg-dark" aria-label="Second navbar example">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">.: SIMA :.</a>

            <div class="collapse navbar-collapse" id="navbarsExample02">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    {{-- MENU PROGDI --}}
                    <li class="nav-item">
                        {{-- Logika: Cek apakah URL mengandung kata 'progdi' --}}
                        <a class="nav-link {{ request()->is('progdi*') ? 'active font-weight-bold' : '' }}" 
                           href="{{ route('progdi.index') }}">
                            Data Progdi
                        </a>
                    </li>

                    {{-- MENU PRIBADI --}}
                    <li class="nav-item">
                        {{-- Logika: Cek apakah URL mengandung kata 'pribadi' --}}
                        <a class="nav-link {{ request()->is('pribadi*') ? 'active font-weight-bold' : '' }}" 
                           href="{{ route('pribadi.index') }}">
                            Data Pribadi
                        </a>
                    </li>

                    {{-- MENU MAHASISWA --}}
                    <li class="nav-item">
                        {{-- Logika: Cek apakah URL mengandung kata 'mahasiswa' --}}
                    
                        <a class="nav-link {{ request()->is('mahasiswa*') ? 'active font-weight-bold' : '' }}" 
                           href="{{ route('mahasiswa.index')}}">
                           Data Mahasiswa
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>
    {{-- END NAVBAR --}}

    <div class="row mt-3">
        <div class="col-lg-12 margin-tb">

            <div class="pull-left">
                <h2>Halaman Mahasiswa USM</h2>
            </div>

            <div class="pull-right mb-2">
                <form class="form" method="get" action="{{ route('search') }}">
                    <div class="form-group w-100 mb-3">
                        <label for="search" class="d-block mr-2">Pencarian</label>
                        <input type="text" name="search"
                               class="form-control w-75 d-inline"
                               id="search"
                               placeholder="Masukkan keyword">
                        <button type="submit" class="btn btn-primary mb-1">Cari</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success mt-2">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
        <tr>
            <th>No.</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Fakultas / Progdi</th>
            <th width="200px">Action</th>
        </tr>
        </thead>

        <tbody>
        @foreach ($mahasiswa as $mhs)
            <tr>
                <td>{{ $mhs->id_pribadi }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama_mahasiswa }}</td>
                <td>{{ $mhs->nm_fakultas }} / {{ $mhs->nm_progdi }}</td>

                <td>
                    <?php
                    if (empty($mhs->nim)) {
                        ?>
                        <a class='btn btn-primary' href='/mahasiswa/daftar/{{ $mhs->id_pribadi }}'>Blm DU</a>
                        <?php
                    } else {
                        echo "<button type='button' class='btn btn-secondary'>Sudah DU</button>";
                    }
                    ?>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {!! $mahasiswa->links() !!}

</div>
</body>
</html>