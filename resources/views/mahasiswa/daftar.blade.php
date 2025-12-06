<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Pribadi Mahasiswa</title>
    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
                        <a class="nav-link {{ request()->is('progdi*') ? 'active font-weight-bold' : '' }}" 
                           href="{{ route('progdi.index') }}">
                            Data Progdi
                        </a>
                    </li>

                    {{-- MENU PRIBADI --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pribadi*') ? 'active font-weight-bold' : '' }}" 
                           href="{{ route('pribadi.index') }}">
                            Data Pribadi
                        </a>
                    </li>

                    {{-- MENU MAHASISWA --}}
                    <li class="nav-item">
                        {{-- Halaman ini bagian dari mahasiswa, jadi ini yang Bold --}}
                        <a class="nav-link {{ request()->is('mahasiswa*') ? 'active font-weight-bold' : '' }}" 
                           href="{{ route('mahasiswa.index') }}">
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
                <h2>Daftar Ulang Mahasiswa Baru</h2>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success mb-1 mt-1">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-xs-6 col-sm-6 col-md-6">
                <div class="form-group">
                    <strong>Program Studi</strong>
                    <select name="id_progdi" class="custom-select mr-sm-2" required>
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach($progdi as $pro)
                            {{-- PERBAIKAN: Gunakan $pro->id, bukan id_progdi --}}
                            <option value="{{ $pro->id }}">{{ $pro->nm_progdi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-xs-6 col-sm-6 col-md-6">
                <div class="form-group">
                    <strong>NIM</strong>
                    <input type="text" name="nim" class="form-control" placeholder="Nomor Induk Mahasiswa" required>
                </div>
            </div>

        </div>

        @foreach($pribadi as $p)

            {{-- PERBAIKAN UTAMA: Gunakan $p->id, bukan id_pribadi --}}
            <input type="hidden" name="id_pribadi" value="{{ $p->id }}">

            <div class="row">

                <div class="col-xs-6 col-sm-6 col-md-6">
                    <div class="form-group">
                        <strong>NIK:</strong>
                        <input type="text" name="nik" value="{{ $p->nik }}" class="form-control" disabled>
                    </div>
                </div>

                <div class="col-xs-6 col-sm-6 col-md-6">
                    <div class="form-group">
                        <strong>Nama Mahasiswa:</strong>
                        <input type="text" name="nama_mahasiswa" value="{{ $p->nama_mahasiswa }}" class="form-control" disabled>
                    </div>
                </div>

            </div>

            <div class="row">

                <div class="col-xs-6 col-sm-6 col-md-6">
                    <div class="form-group">
                        <strong>Tempat Lahir:</strong>
                        <input type="text" name="tempat_lahir" value="{{ $p->tempat_lahir }}" class="form-control" disabled>
                    </div>
                </div>

                <div class="col-xs-6 col-sm-6 col-md-6">
                    <div class="form-group">
                        <strong>Tanggal Lahir:</strong>
                        <input type="date" name="tanggal_lahir" value="{{ $p->tanggal_lahir }}" class="form-control" disabled>
                    </div>
                </div>

            </div>

            <button type="submit" class="btn btn-primary ml-3 mb-3">Daftar</button>

        @endforeach

    </form>
</div>

</body>
</html>