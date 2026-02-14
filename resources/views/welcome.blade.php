<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            margin: 0;
            min-height: 100vh; 
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 1); 
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
        }
        .logo {
            margin-right: 20px;
        }
        .profile {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-left: auto;
            margin-right: 20px;
        }
        .profile img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }
        .settings-icon {
            font-size: 20px;
            color: #000;
        }
        .nav-links {
            display: flex;
            gap: 15px;
        }
        .nav-links a {
            text-decoration: none;
            color: #000;
            padding: 5px 10px;
            font-weight: bold;
        }
        main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .main-background {
            background-image: url('{{ asset('images/welcomebackground.jpeg') }}');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: black;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        .login-button {
            display: inline-block;
            background-color: #FFD700;
            color: #000;
            padding: 15px 30px;
            border-radius: 5px;
            text-align: center;
            transition: background-color 0.3s;
            margin-top: 20px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
        }
        .login-button:hover {
            background-color: #FFC700;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 40px;">
        </div>
        <nav>
          
        </nav>
    </header>
  
    <main class="main-background">
        <h1><strong>Welcome to Joburg Plaza</strong></h1>
        <a href="/login" class="login-button">Login</a>
    </main>
</body>
</html>
