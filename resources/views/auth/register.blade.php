<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABS-SSWA Register</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/62fc8673b7.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Kolom Form -->
        <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
            <div class="w-75 text-center">
                <h2>Login ABS-SSWA</h2>
                <h4>Masukkan Nama dan NISN Siswa</h4>
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form action="{{ route('register.store') }}" method="post" class="mt-4">
                    @csrf
                    <div class="mb-3">
                        <input type="text" id="name" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}" class="form-control">
                        @error('name')
                            <div class="text-danger text-start">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN Siswa" value="{{ old('nisn') }}" class="form-control">
                        @error('nisn')
                            <div class="text-danger text-start">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <input type="email" id="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" class="form-control">
                        @error('email')
                            <div class="text-danger text-start">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" value="{{ old('password') }}" class="form-control">
                        @error('password')
                            <div class="text-danger text-start">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mb-2">Register</button><br>
                    <div>
                        <p>Sudah mempunyai akun..<a href="{{ route('login') }}" class="text-danger text-decoration-none">Login</a> disini</p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Gambar -->
        <div class="col-12 col-md-6">
            <img src="/assets/img/Illustrasi Login.png" alt="Ilustrasi Login" class="img-fluid w-100 h-100" style="object-fit: cover" height="100px">
        </div>
    </div>
</div>
</body>
</html>