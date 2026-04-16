<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Hadiah Eksklusif | AULIA CELL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lexend:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        body {
            background-color: var(--dark);
            min-height: 100vh;
        }

        .catalog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 120px 20px 80px;
        }

        .reward-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 32px;
            margin-top: 60px;
        }

        .reward-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 32px;
            padding: 10px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
        }

        .reward-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .reward-image {
            width: 100%;
            height: 240px;
            background: #0f172a;
            border-radius: 26px;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .reward-info {
            padding: 10px 15px 20px;
        }

        .reward-points {
            display: inline-block;
            background: rgba(6, 182, 212, 0.1);
            color: var(--secondary);
            padding: 6px 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 24px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(2, 6, 23, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('welcome') }}" style="text-decoration: none; font-family: 'Lexend', sans-serif; font-weight: 800; font-size: 24px; color: white;">
            AULIA CELL<span style="color: var(--primary);">.</span>
        </a>
        <a href="{{ route('welcome') }}" class="btn-premium btn-secondary-premium">
            Kembali ke Beranda
        </a>
    </nav>

    <div class="catalog-container">
        <div style="text-align: center;">
            <span style="color: var(--secondary); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px;">Exclusive Collections</span>
            <h1 style="font-size: 48px; color: white; margin-top: 10px;">Katalog <span class="gradient-text">Hadiah Pilihan</span></h1>
            <p style="color: var(--gray); max-width: 600px; margin: 20px auto 0;">Gunakan poin yang Anda kumpulkan untuk mendapatkan berbagai produk eksklusif dari katalog kami.</p>
        </div>

        <div class="reward-grid">
            @foreach($rewards as $reward)
            <div class="reward-card">
                @if($reward->image)
                    <img src="{{ asset('storage/' . $reward->image) }}" alt="{{ $reward->name }}" class="reward-image">
                @else
                    <div class="reward-image" style="display: flex; align-items: center; justify-content: center; color: #1e293b;">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    </div>
                @endif
                <div class="reward-info">
                    <div class="reward-points">{{ number_format($reward->points_required) }} pts</div>
                    <h3 style="color: white; font-size: 20px; margin-bottom: 8px;">{{ $reward->name }}</h3>
                    <p style="color: var(--gray); font-size: 14px; margin-bottom: 24px;">{{ Str::limit($reward->description, 80) }}</p>
                    
                    <a href="{{ route('public.identify', ['reward' => $reward->id]) }}" class="btn-premium btn-primary-premium" style="width: 100%; justify-content: center;">
                        Tukarkan Poin
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer style="border-top: 1px solid rgba(255,255,255,0.05); padding: 40px 20px; text-align: center; background: rgba(2, 6, 23, 0.5); margin-top: 80px;">
        <p style="color: #475569; font-size: 14px;">© 2025 Sahabat Setia Aulia Cell Program. All rights reserved.</p>
    </footer>
</body>
</html>
