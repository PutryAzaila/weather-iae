@extends('layouts.app')
@section('title', 'Weather Stations')
@section('page-title', 'Weather Stations')
@section('page-sub', 'Semua stasiun cuaca aktif di Singapore')

@section('content')

@if(isset($error))
<div style="margin-bottom:20px;padding:12px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;color:#dc2626;font-size:14px;display:flex;align-items:center;gap:8px;">
    <i class="fa-solid fa-triangle-exclamation"></i> {{ $error }}
</div>
@endif

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h3 style="font-weight:600;color:#0f172a;font-size:15px;">Semua Stasiun</h3>
            <p style="font-size:12px;color:#94a3b8;margin-top:2px;">{{ count($stations) }} stasiun aktif</p>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <th style="text-align:left;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;">Station</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-temperature-half"></i> Suhu</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-droplet"></i> Kelembapan</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-cloud-rain"></i> Hujan</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;"><i class="fa-solid fa-wind"></i> Angin</th>
                    <th style="text-align:right;padding:9px 12px;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;">Kondisi</th>
                    <th style="padding:9px 12px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($stations as $s)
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
                    $tempColor = ($s['temperature_c'] ?? 0) > 31 ? '#ef4444' : '#0f172a';
                @endphp
                <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                    <td style="padding:12px 12px;">
                        <p style="font-weight:600;color:#0f172a;font-size:13px;">{{ $s['station_name'] }}</p>
                        <p class="mono" style="font-size:11px;color:#94a3b8;">{{ $s['station_id'] }}</p>
                    </td>
                    <td class="mono" style="padding:12px;text-align:right;font-weight:600;color:{{ $tempColor }};">{{ $s['temperature_c'] !== null ? $s['temperature_c'].'°C' : '–' }}</td>
                    <td class="mono" style="padding:12px;text-align:right;color:#475569;">{{ $s['humidity_pct'] !== null ? $s['humidity_pct'].'%' : '–' }}</td>
                    <td class="mono" style="padding:12px;text-align:right;color:#475569;">{{ $s['rainfall_mm'] !== null ? $s['rainfall_mm'].' mm' : '–' }}</td>
                    <td class="mono" style="padding:12px;text-align:right;color:#475569;">{{ $s['wind_speed_ms'] !== null ? $s['wind_speed_ms'].' m/s' : '–' }}</td>
                    <td style="padding:12px;text-align:right;">
                        <span class="badge-condition" style="background:{{ $badgeBg }};color:{{ $badgeColor }};">{{ $cond }}</span>
                    </td>
                    <td style="padding:12px;text-align:right;">
                        <a href="{{ route('weather.detail', $s['station_id']) }}"
                           style="display:inline-flex;align-items:center;gap:4px;padding:5px 12px;border-radius:8px;background:#f0f9ff;color:#0284c7;font-size:12px;font-weight:600;text-decoration:none;">
                            Detail <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="padding:48px;text-align:center;color:#94a3b8;">Tidak ada data stasiun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
