<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - {{ $title ?? 'Nama Saya' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #007bff;
        }
        .section-title {
            border-left: 5px solid #007bff;
            padding-left: 10px;
            margin-top: 30px;
            font-weight: bold;
        }
        .card-skill {
            transition: all 0.3s;
        }
        .card-skill:hover {
            transform: scale(1.05);
            background-color: #f0f8ff;
        }
    </style>
</head>
<body>
    @include('includes.header')

    <main class="container my-4">
        @yield('content')
    </main>

    @include('includes.footer')
</body>
</html>
