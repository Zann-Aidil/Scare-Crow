<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Scarecrow Monitoring' }}</title>
    <meta name="description" content="Dashboard monitoring realtime sistem scarecrow otomatis ESP32 dengan deteksi gerakan PIR, kontrol servo, dan buzzer.">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Livewire Styles --}}
    @livewireStyles

    <style>
        /* ================================================
           SCARECROW MONITORING - Design System
           ================================================ */
        :root {
            --bg-primary:    #0a0e1a;
            --bg-secondary:  #111827;
            --bg-card:       #161d2e;
            --bg-card-hover: #1c2540;
            --border:        rgba(99, 120, 255, 0.12);
            --border-glow:   rgba(99, 120, 255, 0.35);

            --accent-blue:   #6378ff;
            --accent-cyan:   #06b6d4;
            --accent-green:  #10d971;
            --accent-red:    #ff4d6d;
            --accent-orange: #ff8c42;
            --accent-yellow: #ffd166;

            --text-primary:  #f0f4ff;
            --text-secondary:#8892b0;
            --text-muted:    #4a5568;

            --glow-blue:     0 0 30px rgba(99, 120, 255, 0.25);
            --glow-green:    0 0 30px rgba(16, 217, 113, 0.25);
            --glow-red:      0 0 30px rgba(255, 77, 109, 0.25);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,120,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,120,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* Glow orb */
        body::after {
            content: '';
            position: fixed;
            top: -200px;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 400px;
            background: radial-gradient(ellipse, rgba(99,120,255,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .app-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 60px;
        }

        /* HEADER */
        .app-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 0 32px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-cyan));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: var(--glow-blue);
        }

        .logo-text h1 {
            font-size: 1.4rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff 0%, var(--accent-cyan) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .logo-text p {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .header-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            color: var(--text-secondary);
            background: var(--bg-card);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 8px;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: var(--border-glow); border-radius: 3px; }
    </style>
</head>
<body>
<div class="app-wrapper">
    <header class="app-header">
        <div class="logo-area">
            <div class="logo-icon">🐦‍⬛</div>
            <div class="logo-text">
                <h1>Scarecrow Monitor</h1>
                <p>ESP32 Realtime Monitoring System</p>
            </div>
        </div>
        <div class="header-time" id="header-clock">--:--:--</div>
    </header>

    {{ $slot }}
</div>

<script>
    // Live clock
    function updateClock() {
        const now = new Date();
        document.getElementById('header-clock').textContent =
            now.toLocaleTimeString('id-ID', { hour12: false });
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>

@livewireScripts
</body>
</html>
