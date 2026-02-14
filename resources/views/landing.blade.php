<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Landing Page</title>
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <img src="assets/yegna.png" alt="Logo" height="80" width="90" class="navbar-brand" />
        @auth
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Logout</button>
            </form>
        @else
            <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
        @endauth
    </nav>

    <div class="container">
        <h1>Welcome to the Landing Page!</h1>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
