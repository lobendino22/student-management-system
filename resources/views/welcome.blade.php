<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | MyApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6c5ce7, #a29bfe);
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            padding: 40px;
            background: rgba(255,255,255,0.1);
            text-align: center;
            width: 400px;
        }
        .card h1 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        .btn-custom {
            width: 100%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="card shadow">
        <h1>Welcome to MyApp</h1>
        <p class="mb-4">Manage your students, classes, and sections efficiently.</p>

        @guest
            <a href="{{ route('login') }}" class="btn btn-light btn-custom">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-light btn-custom">Register</a>
        @else
            <a href="{{ route('students.index') }}" class="btn btn-light btn-custom">Go to Dashboard</a>
        @endguest
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
