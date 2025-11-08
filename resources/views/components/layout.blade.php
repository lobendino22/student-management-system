<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laravel App' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #343a40;
            padding-top: 20px;
            position: fixed;
        }
        .sidebar a {
            color: #ddd;
            display: block;
            padding: 12px 20px;
            font-size: 15px;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #495057;
            color: #fff;
        }
        .content-area {
            margin-left: 250px;
            padding: 25px;
        }
        .content-wrapper {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }
    </style>
</head>
<body>

   @auth
<div class="sidebar">
    <h4 class="text-center text-white mb-4">MyApp</h4>
 <a class="d-flex justify-content-between align-items-center" 
       data-bs-toggle="collapse" 
       href="#profileMenu" 
       role="button" 
       aria-expanded="false" 
       aria-controls="profileMenu"
       style="cursor:pointer;">
        👤 {{ Auth::user()->name }}
        <span>▾</span>
    </a>

    <div class="collapse" id="profileMenu">
        <a href="{{ route('profile.edit') }}" class="ps-4">⚙ Edit Profile</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-link text-start w-100 text-danger ps-4 mt-1" 
                    style="text-decoration:none;">
                🔓 Logout
            </button>
        </form>
    </div> 
    <a href="{{ route('students.index') }}">📘 Students</a>

    <a href="{{ route('classes.index') }}">🏫 Classes</a>

    <a href="{{ route('sections.index') }}">📂 Sections</a>

    <hr class="border-secondary">

    <!-- ✅ Profile dropdown -->
   
</div>
@endauth

    <!-- ✅ Main Content -->
    <div class="content-area">
        <div class="content-wrapper">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
