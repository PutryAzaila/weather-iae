@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Ringkasan cuaca real-time seluruh Singapore')

@section('content')

@if(isset($error))
<div style="margin-bottom:20px;padding:12px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;color:#dc2626;font-size:14px;display:flex;align-items:center;gap:8px;">
    <i class="fa-solid fa-triangle-exclamation"></i> Gagal mengambil data: {{ $error }}
</div>
@endif

\<div style="position:relative;overflow:hidden;border-radius:20px;background:linear-gradient(135deg,#0284c7,#1d4ed8,#4338ca);padding:32px 36px;margin-bottom:24px;color:#fff;">
    <div style="position:relative;z-index:1;">
        <p style="color:#7dd3fc;font-size:12px;font-weight:500;margin-bottom:4px;letter-spacing:0.05em;text-transform:uppercase;">Selamat datang di</p>
        <h2 style="font-size:26px;font-weight:700;margin-bottom:6px;">WeatherWatch Dashboard</h2>
        <p style="color:#bae6fd;font-size:13px;">
            Memantau <strong>{{ $summary['total'] ?? 0 }}</strong> stasiun cuaca aktif di Singapore secara real-time.
        </p>
    </div>
    <div style="position:absolute;right:-30px;top:-30px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>
    <div style="position:absolute;right:70px;bottom:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>
    <i class="fa-solid fa-cloud-sun-rain" style="position:absolute;top:20px;right:28px;font-size:60px;color:rgba(255,255,255,0.12);"></i>
</div>

@if($summary)
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">

    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
            <div style="width:38px;height:38px;border-radius:10px;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-temperature-half" style="color:#f97316;font-size:16px;"></i>
            </div>
            <span style="font-size:11px;color:#94a3b8;font-weight:500;">Avg. Suhu</span>
        </div>
        <p class="mono" style="font-size:30px;font-weight:700;color:#0f172a;">{{ $summary['avg_temp'] ?? '–' }}<span style="font-size:16px;color:#94a3b8;font-weight:400;">°C</span></p>
        <p style="font-size:12px;color:#94a3b8;margin-top:4px;">Rata-rata semua stasiun</p>
    </div>

    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
            <div style="width:38px;height:38px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-droplet" style="color:#3b82f6;font-size:16px;"></i>
            </div>
            <span style="font-size:11px;color:#94a3b8;font-weight:500;">Avg. Kelembapan</span>
        </div>
        <p class="mono" style="font-size:30px;font-weight:700;color:#0f172a;">{{ $summary['avg_humid'] ?? '–' }}<span style="font-size:16px;color:#94a3b8;font-weight:400;">%</span></p>
        <p style="font-size:12px;color:#94a3b8;margin-top:4px;">Rata-rata semua stasiun</p>
    </div>

    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
            <div style="width:38px;height:38px;border-radius:10px;background:#fef2f2;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-fire" style="color:#ef4444;font-size:16px;"></i>
            </div>
            <span style="font-size:11px;color:#94a3b8;font-weight:500;">Terpanas</span>
        </div>
        @if($summary['hottest'])
        <p style="font-size:16px;font-weight:700;color:#0f172a;line-height:1.3;">{{ $summary['hottest']['station_name'] }}</p>
        <p class="mono" style="font-size:13px;color:#ef4444;font-weight:600;margin-top:4px;">{{ $summary['hottest']['temperature_c'] }}°C</p>
        @else<p style="color:#94a3b8;">–</p>@endif
    </div>

    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
            <div style="width:38px;height:38px;border-radius:10px;background:#f0f9ff;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-cloud-showers-heavy" style="color:#0284c7;font-size:16px;"></i>
            </div>
            <span style="font-size:11px;color:#94a3b8;font-weight:500;">Hujan Terbesar</span>
        </div>
        @if($summary['wettest'])
        <p style="font-size:16px;font-weight:700;color:#0f172a;line-height:1.3;">{{ $summary['wettest']['station_name'] }}</p>
        <p class="mono" style="font-size:13px;color:#0284c7;font-weight:600;margin-top:4px;">{{ $summary['wettest']['rainfall_mm'] }} mm</p>
        @else<p style="color:#94a3b8;">–</p>@endif
    </div>

</div>
@endif

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
        <div>
            <h3 style="font-weight:600;color:#0f172a;font-size:15px;">Stasiun Terbaru</h3>
            <p style="font-size:12px;color:#94a3b8;margin-top:2px;">6 stasiun dari total {{ $summary['total'] ?? 0 }}</p>
        </div>
        <a href="{{ route('weather.stations') }}" style="font-size:12px;font-weight:600;color:#0284c7;text-decoration:none;display:flex;align-items:center;gap:4px;">
            Lihat Semua <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
        </a>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <th style="text-align:left;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;">Stasiun</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-temperature-half"></i> Suhu</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-droplet"></i> Lembap</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-cloud-rain"></i> Hujan</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;">Kondisi</th>
                    <th style="padding:9px 12px;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($preview as $s)
                @php
                    $cond = $s['condition'];
                    $badgeBg = match(true) {
                        str_contains($cond,'Lebat')  => '#dbeafe', str_contains($cond,'Hujan')  => '#e0f2fe',
                        str_contains($cond,'Lembap') => '#ccfbf1', str_contains($cond,'Kering') => '#fef3c7',
                        default => '#f1f5f9',
                    };
                    $badgeColor = match(true) {
                        str_contains($cond,'Lebat')  => '#1d4ed8', str_contains($cond,'Hujan')  => '#0284c7',
                        str_contains($cond,'Lembap') => '#0f766e', str_contains($cond,'Kering') => '#b45309',
                        default => '#475569',
                    };
                @endphp
                <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                    <td style="padding:12px 12px;">
                        <p style="font-weight:600;color:#0f172a;font-size:13px;">{{ $s['station_name'] }}</p>
                        <p class="mono" style="font-size:11px;color:#94a3b8;">{{ $s['station_id'] }}</p>
                    </td>
                    <td class="mono" style="padding:12px;text-align:right;font-weight:600;color:#0f172a;">{{ $s['temperature_c'] !== null ? $s['temperature_c'].'°C' : '–' }}</td>
                    <td class="mono" style="padding:12px;text-align:right;color:#475569;">{{ $s['humidity_pct'] !== null ? $s['humidity_pct'].'%' : '–' }}</td>
                    <td class="mono" style="padding:12px;text-align:right;color:#475569;">{{ $s['rainfall_mm'] !== null ? $s['rainfall_mm'].' mm' : '–' }}</td>
                    <td style="padding:12px;text-align:right;">
                        <span class="badge-condition" style="background:{{ $badgeBg }};color:{{ $badgeColor }};">{{ $cond }}</span>
                    </td>
                    <td style="padding:12px;text-align:right;">
                        <a href="{{ route('weather.detail', $s['station_id']) }}" style="font-size:12px;font-weight:600;color:#0284c7;text-decoration:none;">Detail →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
