<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4e73df;
            --primary-dark: #2e59d9;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #f0f2ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .welcome-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 0.5rem 2rem rgba(58, 59, 69, 0.15);
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .welcome-title {
            color: var(--primary);
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 1rem;
        }
        
        .welcome-subtitle {
            color: #6c757d;
            margin-bottom: 2.5rem;
        }
        
        .btn-welcome {
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            width: 200px;
            margin: 0.5rem;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-card">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <h1 class="welcome-title">Simple Dashboard</h1>
            <p class="welcome-subtitle">Login atau Register untuk melanjutkan</p>
            
            <div class="d-flex flex-column">
                <a href="{{ route('login') }}" class="btn btn-primary btn-welcome">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-welcome">
                    <i class="fas fa-user-plus me-2"></i>Register
                </a>
            </div>
        </div>
    </div>
</body>
</html>