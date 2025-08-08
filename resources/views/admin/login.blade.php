<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABS-SSWA Login</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/62fc8673b7.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Kolom Form -->
        <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
            <div class="w-75 text-center">
                <h2>Login Admin ABS-SSWA</h2>
                <h4>Masukkan Email dan Password Admin</h4>
                <form action="{{ route('login.admin') }}" method="post" class="mt-4">
                    @csrf
                    <div class="mb-3">
                        <input type="email" id="email" name="email" placeholder="Masukkan Email" value="{{ old('email') }}" class="form-control">
                        @error('email')
                            <div class="text-danger text-start">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <input type="password" id="password" name="password" placeholder="Masukkan Password" value="{{ old('password') }}" class="form-control">
                        @error('password')
                            <div class="text-danger text-start">{{ $message }}</div>
                        @enderror
                    </div>
                    <input type="hidden" name="role" value="admin">
                    <button type="submit" class="btn btn-primary mb-2">Login</button><br>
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