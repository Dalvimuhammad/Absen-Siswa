<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABS-SSWA</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/62fc8673b7.js" crossorigin="anonymous"></script>
</head>
<body>

    <!-- Login Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container mx-auto ">
            <a class="navbar-brand" href="#">ABS-SSWA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active px-5" aria-current="page" href="{{ route('dashboard.admin') }}">Home</a>
                <a class="nav-link active px-5" aria-current="page" href="/admin/siswa">Daftar Siswa</a>
                <a class="nav-link active px-5" aria-current="page" href="{{ route('rekap.admin') }}">Daftar Absensi</a>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-danger">Log Out</button>
                </form>
            </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>