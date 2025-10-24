<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Simple Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4e73df;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #f0f2ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 0.5rem 2rem rgba(58, 59, 69, 0.15);
            padding: 2.5rem;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .register-title {
            color: var(--primary);
            font-weight: 700;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 2px solid #e3e6f0;
        }
        
        .btn-register {
            background: var(--primary);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <h2 class="register-title">
                <i class="fas fa-user-plus me-2"></i>Register
            </h2>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" 
                           placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" 
                           placeholder="Masukkan email" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" 
                           placeholder="Minimal 6 karakter" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" name="password_confirmation" 
                           placeholder="Ulangi password" required>
                </div>
                
                <button type="submit" class="btn btn-register text-white mb-3">
                    <i class="fas fa-user-plus me-2"></i>Register
                </button>
                
                <div class="text-center">
                    <span>Sudah punya akun? </span>
                    <a href="{{ route('login') }}" class="text-decoration-none">Login di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>