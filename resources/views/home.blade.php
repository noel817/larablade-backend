<!DOCTYPE html>
<html>
<head>
    <title>Halaman Utama</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f4f4f4;
            margin-top: 100px;
        }
        .container {
            background: white;
            padding: 30px;
            display: inline-block;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        a {
            text-decoration: none;
            color: white;
            background: #3490dc;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 5px;
            display: inline-block;
        }
        a:hover {
            background: #2779bd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat Datang di Aplikasi Resto Laravel 🍽️</h1>
        <p>Pilih salah satu untuk melanjutkan:</p>
        <a href="{{ route('register.form') }}">Register</a>
        <a href="/login">Login</a>
    </div>
</body>
</html>
