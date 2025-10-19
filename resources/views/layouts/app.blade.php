<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Manajemen Gudang') }}</title>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        nav { background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 15px 0; }
        nav .nav-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 18px; font-weight: bold; color: #2c3e50; }
        nav .nav-links { display: flex; gap: 20px; }
        nav a { text-decoration: none; color: #555; font-weight: 600; padding: 10px 15px; border-radius: 5px; transition: 0.2s; }
        nav a:hover { background: #f0f0f0; color: #3498db; }
        main { max-width: 1200px; margin: 0 auto; padding: 20px; }
    </style>
    
    @livewireStyles
</head>
<body>
    <nav>
        <div class="nav-container">
            <div class="logo">📦 Manajemen Gudang</div>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/gudang">Gudang</a>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
