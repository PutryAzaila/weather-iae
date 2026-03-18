@extends('layouts.app')
@section('title', 'Favorite Stations')
@section('page-title', 'Favorite Stations')
@section('page-sub', 'Stasiun favorit yang Anda simpan')

@section('content')

@if(isset($error))
<div style="margin-bottom:20px;padding:12px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;color:#dc2626;font-size:14px;display:flex;align-items:center;gap:8px;">
    <i class="fa-solid fa-triangle-exclamation"></i> Gagal mengambil data cuaca: {{ $error }}
</div>
@endif

@forelse($favs as $fav)
@php $w = $weatherData[$fav->station_id] ?? null; @endphp

<div class="card" style="margin-bottom:14px;display:flex;flex-direction:row;align-items:center;gap:20px;flex-wrap:wrap;">

    <div style="flex:1;min-width:180px;">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
            <i class="fa-solid fa-star" style="color:#f59e0b;font-size:16px;"></i>
            <span style="font-weight:700;color:#0f172a;font-size:14px;">{{ $fav->station_name }}</span>
            <span class="mono" style="font-size:11px;color:#94a3b8;background:#f1f5f9;padding:2px 8px;border-radius:6px;">{{ $fav->station_id }}</span>
        </div>
        @if($fav->location)
        <p style="font-size:12px;color:#94a3b8;padding-left:24px;display:flex;align-items:center;gap:4px;">
            <i class="fa-solid fa-location-dot" style="font-size:11px;"></i> {{ $fav->location }}
        </p>
        @endif
    </div>

    @if($w)
    <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:center;">
        <div style="text-align:center;">
            <p style="font-size:10px;color:#94a3b8;margin-bottom:2px;display:flex;align-items:center;justify-content:center;gap:3px;">
                <i class="fa-solid fa-temperature-half"></i> Suhu
            </p>
            <p class="mono" style="font-weight:700;color:#0f172a;font-size:15px;">{{ $w['temperature_c'] ?? '–' }}°C</p>
        </div>
        <div style="text-align:center;">
            <p style="font-size:10px;color:#94a3b8;margin-bottom:2px;display:flex;align-items:center;justify-content:center;gap:3px;">
                <i class="fa-solid fa-droplet"></i> Lembap
            </p>
            <p class="mono" style="font-weight:700;color:#0f172a;font-size:15px;">{{ $w['humidity_pct'] ?? '–' }}%</p>
        </div>
        <div style="text-align:center;">
            <p style="font-size:10px;color:#94a3b8;margin-bottom:2px;display:flex;align-items:center;justify-content:center;gap:3px;">
                <i class="fa-solid fa-cloud-rain"></i> Hujan
            </p>
            <p class="mono" style="font-weight:700;color:#0f172a;font-size:15px;">{{ $w['rainfall_mm'] ?? '–' }} mm</p>
        </div>
        <div style="text-align:center;">
            <p style="font-size:10px;color:#94a3b8;margin-bottom:2px;">Kondisi</p>
            @php
                $c = $w['condition'];
                $bg = match(true) {
                    str_contains($c,'Lebat')  => '#dbeafe', str_contains($c,'Hujan')  => '#e0f2fe',
                    str_contains($c,'Lembap') => '#ccfbf1', str_contains($c,'Kering') => '#fef3c7',
                    default => '#f1f5f9',
                };
                $tc = match(true) {
                    str_contains($c,'Lebat')  => '#1d4ed8', str_contains($c,'Hujan')  => '#0284c7',
                    str_contains($c,'Lembap') => '#0f766e', str_contains($c,'Kering') => '#b45309',
                    default => '#475569',
                };
            @endphp
            <span class="badge-condition" style="background:{{ $bg }};color:{{ $tc }};">{{ $c }}</span>
        </div>
    </div>
    @else
    <p style="font-size:12px;color:#94a3b8;font-style:italic;">Data cuaca tidak tersedia</p>
    @endif

    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
        <a href="{{ route('weather.detail', $fav->station_id) }}"
           style="padding:6px 14px;border-radius:8px;background:#f0f9ff;color:#0284c7;font-size:12px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;">
            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:10px;"></i> Detail
        </a>
        <form action="{{ route('weather.favorites.destroy', $fav->id) }}" method="POST"
              onsubmit="return confirm('Hapus stasiun ini dari favorit?')">
            @csrf @method('DELETE')
            <button type="submit"
                    style="padding:6px 14px;border-radius:8px;background:#fef2f2;color:#dc2626;font-size:12px;font-weight:600;border:none;cursor:pointer;display:flex;align-items:center;gap:5px;font-family:'DM Sans',sans-serif;">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </form>
    </div>

</div>
@empty
<div class="card" style="text-align:center;padding:72px 24px;">
    <i class="fa-solid fa-star" style="font-size:52px;color:#fde68a;margin-bottom:16px;display:block;"></i>
    <p style="font-weight:600;color:#475569;font-size:18px;">Belum ada stasiun favorit</p>
    <p style="color:#94a3b8;font-size:14px;margin-top:8px;margin-bottom:24px;">
        Buka halaman Detail stasiun dan klik tombol Simpan Favorit
    </p>
    <a href="{{ route('weather.stations') }}"
       style="display:inline-flex;align-items:center;gap:6px;padding:10px 20px;border-radius:10px;background:#0284c7;color:#fff;font-weight:600;font-size:14px;text-decoration:none;">
        <i class="fa-solid fa-tower-broadcast"></i> Jelajahi Stasiun
    </a>
</div>
@endforelse

@endsection
