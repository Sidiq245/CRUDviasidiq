<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LogBook - Catatan Harian Magang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #09090b;
            color: #d4d4d8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .container {
            background: #18181b;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            padding: 40px;
            max-width: 550px;
            width: 90%;
            text-align: center;
            position: relative;
            border: 1px solid #27272a;
        }
        .logo-circle {
            display: inline-block;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #ff8f26;
            line-height: 60px;
            font-size: 30px;
            margin-bottom: 20px;
        }
        .container h1 {
            color: #fff;
            font-size: 32px;
            margin-bottom: 10px;
        }
        .container p {
            font-size: 16px;
            color: #a1a1aa;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-login {
            background: #ff8f26;
            color: white;
        }
        .btn-login:hover {
            background: #e57e1d;
        }
        .btn-white {
            background: #27272a;
            color: white;
            border: 1px solid #3f3f46;
        }
        .btn-white:hover {
            background: #3f3f46;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-circle">📖</div>
        <h1>LogBook</h1>
        <p>Sistem pencatatan harian magang yang modern, <br>mudah digunakan, dan tersimpan rapi di database.</p>
        
        <div class="action-buttons">
            @auth
                <a href="/admin" class="btn btn-white">Dashboard</a>
            @else
                <a href="/admin" class="btn btn-login">Login</a>
            @endauth
        </div>
    </div>
</body>
</html>