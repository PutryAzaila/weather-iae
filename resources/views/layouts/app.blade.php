<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WeatherWatch') SG Weather Monitor</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .mono { font-family: 'DM Mono', monospace; }

        .sidebar { width: 240px; flex-shrink: 0; background: #ffffff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; overflow-y: auto; }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; border-radius: 10px;
            color: #64748b; font-size: 14px; font-weight: 500;
            text-decoration: none; transition: all 0.15s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover { color: #0284c7; background: #f0f9ff; }
        .sidebar-link.active { color: #0284c7; background: #e0f2fe; font-weight: 600; }
        .sidebar-link i { width: 18px; text-align: center; font-size: 15px; }

        .card { background: #fff; border-radius: 16px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; padding: 24px; }
        .badge-condition { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }

        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }
    </style>
</head>

<body style="height:100%;background:#f8fafc;">
<div style="display:flex;height:100vh;overflow:hidden;">

    <aside class="sidebar">
        <div style="padding:20px 20px 16px;border-bottom:1px solid #f1f5f9;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#38bdf8,#0284c7);display:flex;align-items:center;justify-content:center;">
                    <i class="fa-solid fa-cloud-sun" style="color:#fff;font-size:16px;"></i>
                </div>
                <div>
                    <p style="font-weight:700;font-size:14px;color:#0f172a;line-height:1.2;">WeatherWatch</p>
                    <p style="font-size:11px;color:#94a3b8;">Singapore NEA</p>
                </div>
            </div>
        </div>

        <nav style="flex:1;padding:16px 12px;">
            <p style="padding:0 14px;font-size:10px;font-weight:700;color:#cbd5e1;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px;">Menu</p>

            <a href="{{ route('weather.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('weather.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="{{ route('weather.stations') }}"
               class="sidebar-link {{ request()->routeIs('weather.stations') ? 'active' : '' }}">
                <i class="fa-solid fa-tower-broadcast"></i> Weather Stations
            </a>
            <a href="{{ route('weather.compare') }}"
               class="sidebar-link {{ request()->routeIs('weather.compare') ? 'active' : '' }}">
                <i class="fa-solid fa-scale-balanced"></i> Compare
            </a>
            <a href="{{ route('weather.favorites') }}"
               class="sidebar-link {{ request()->routeIs('weather.favorites') ? 'active' : '' }}">
                <i class="fa-solid fa-star"></i> Favorites
            </a>
        </nav>

        <div style="padding:14px 20px;border-top:1px solid #f1f5f9;">
            <p style="font-size:11px;color:#cbd5e1;">Sumber: data.gov.sg / NEA</p>
            <p style="font-size:11px;color:#e2e8f0;margin-top:2px;">Real-time · ~1 menit sekali</p>
        </div>
    </aside>

    <main style="flex:1;overflow-y:auto;">
        {{-- Top Bar --}}
        <div style="position:sticky;top:0;z-index:10;background:rgba(255,255,255,0.9);backdrop-filter:blur(8px);border-bottom:1px solid #e2e8f0;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <h1 style="font-size:17px;font-weight:600;color:#0f172a;">@yield('page-title', 'Dashboard')</h1>
                <p style="font-size:12px;color:#94a3b8;margin-top:1px;">@yield('page-sub', 'Realtime Weather Monitoring — Singapore')</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="width:7px;height:7px;border-radius:50%;background:#34d399;display:inline-block;animation:pulse 2s infinite;"></span>
                <span style="font-size:12px;color:#94a3b8;font-weight:500;">Live</span>
            </div>
        </div>

        @if(session('success'))
        <div style="margin:20px 28px 0;padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;color:#15803d;font-size:14px;font-weight:500;display:flex;align-items:center;gap:8px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
        @endif

        <div style="padding:24px 28px;">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
