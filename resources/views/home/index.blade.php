<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hal Data Pribadi Mahasiswa</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container mt-2">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand navbar-dark bg-dark" aria-label="Second navbar example">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">.: SIMA :.</a>

            <div class="collapse navbar-collapse" id="navbarsExample02">
                <ul class="navbar-nav me-auto">

                    {{-- MENU HOME --}}
                    <li class="nav-item">
                        {{-- Logika: Cek jika URL adalah root '/' atau 'home' --}}
                        <a class="nav-link {{ (request()->is('/') || request()->is('home*')) ? 'active font-weight-bold' : '' }}" 
                           aria-current="page"
                           href="{{ route('home.index') }}">
                            Home
                        </a>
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
                    <h2>Data Mahasiswa Universitas Semarang</h2>
                </div>
            </div>
        </div>

        <div style="width: 80%; margin: auto;">
            <canvas id="barChart"></canvas>
        </div>

        <script>
            var ctx = document.getElementById('barChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($data['labels']),
                    datasets: [{
                        label: 'Jenis Data ',
                        data: @json($data['data']),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255,99,132,1)',
                            'rgba(54, 162, 235, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    </div>
</body>
</html>