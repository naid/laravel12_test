<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <style>
            body {
                font-family: 'Figtree', sans-serif;
                margin: 0;
                padding: 0;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .container {
                text-align: center;
                background: white;
                padding: 3rem;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                max-width: 600px;
                margin: 2rem;
            }
            .logo {
                width: 100px;
                height: 100px;
                margin: 0 auto 2rem;
                background: #ff2d20;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 2rem;
                font-weight: bold;
            }
            h1 {
                color: #333;
                margin-bottom: 1rem;
                font-size: 2.5rem;
            }
            .subtitle {
                color: #666;
                font-size: 1.2rem;
                margin-bottom: 2rem;
            }
            .links {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
            }
            .link {
                background: #667eea;
                color: white;
                padding: 0.75rem 1.5rem;
                text-decoration: none;
                border-radius: 8px;
                transition: background 0.3s;
            }
            .link:hover {
                background: #5a6fd8;
            }
            .status {
                margin-top: 2rem;
                padding: 1rem;
                background: #f8f9fa;
                border-radius: 8px;
                color: #28a745;
                font-weight: 600;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="logo">L</div>
            <h1>Laravel Docker Test</h1>
            <p class="subtitle">Your Laravel application is running successfully in Docker!</p>
            
            <div class="links">
                <a href="https://laravel.com/docs" class="link">Documentation</a>
                <a href="http://localhost:8081" class="link">phpMyAdmin</a>
                <a href="https://github.com/laravel/laravel" class="link">GitHub</a>
            </div>
            
            <div class="status">
                ✅ Laravel {{ Illuminate\Foundation\Application::VERSION }} (PHP {{ PHP_VERSION }})
            </div>
        </div>
    </body>
</html>

