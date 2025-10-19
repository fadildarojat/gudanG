<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Manajemen Gudang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; flex-direction: column; }
        nav { background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 15px 0; }
        nav .nav-container { max-width: 1000px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 20px; font-weight: bold; color: #2c3e50; }
        nav .nav-links { display: flex; gap: 20px; }
        nav a { text-decoration: none; color: #555; font-weight: 600; padding: 10px 15px; border-radius: 5px; transition: 0.2s; }
        nav a:hover { background: #f0f0f0; color: #667eea; }
        .hero { flex: 1; display: flex; align-items: center; justify-content: center; text-align: center; color: white; padding: 40px 20px; }
        .hero-content h1 { font-size: 48px; margin-bottom: 15px; font-weight: 700; }
        .hero-content p { font-size: 20px; margin-bottom: 30px; opacity: 0.95; }
        .hero-content .btn-cta { display: inline-block; padding: 14px 40px; background: white; color: #667eea; font-weight: 700; font-size: 16px; border-radius: 6px; text-decoration: none; transition: 0.2s; border: 2px solid transparent; }
        .hero-content .btn-cta:hover { background: #667eea; color: white; border-color: white; }
        .features { background: white; padding: 40px 20px; }
        .features-container { max-width: 1000px; margin: 0 auto; }
        .features-container h2 { text-align: center; margin-bottom: 30px; color: #2c3e50; font-size: 28px; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .feature-card { padding: 20px; border-left: 4px solid #667eea; background: #f8f9fa; border-radius: 5px; }
        .feature-card h3 { color: #2c3e50; margin-bottom: 10px; font-size: 18px; }
        .feature-card p { color: #7f8c8d; font-size: 14px; line-height: 1.6; }
        .feature-icon { font-size: 32px; margin-bottom: 10px; }
    </style>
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

    <div class="hero">
        <div class="hero-content">
            <h1>Manajemen Gudang</h1>
            <p>Kelola data gudang dengan sistem yang sederhana dan mudah digunakan</p>
            <a href="/gudang" class="btn-cta">Mulai Sekarang →</a>
        </div>
    </div>

    <div class="features">
        <div class="features-container">
            <h2>Fitur Utama</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Input Data</h3>
                    <p>Tambahkan data gudang baru dengan mudah melalui form yang sederhana</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Lihat Statistik</h3>
                    <p>Pantau total kapasitas dan rata-rata gudang secara real-time</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✏️</div>
                    <h3>Edit & Hapus</h3>
                    <p>Perbarui atau hapus data gudang kapan saja dengan mudah</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
