@extends('layouts.app')
@section('title', $station ? $station['station_name'] : 'Detail')
@section('page-title', $station ? $station['station_name'] : 'Detail Station')
@section('page-sub', 'Data cuaca lengkap dan kondisi terkini')

@section('content')

<div style="margin-bottom:16px;">
    <a href="{{ route('weather.stations') }}" style="font-size:13px;color:#94a3b8;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <i class="fa-solid fa-arrow-left" style="font-size:11px;"></i> Kembali ke Stations
    </a>
</div>

@if(!$station)
<div class="card" style="text-align:center;padding:64px;">
    <i class="fa-solid fa-magnifying-glass" style="font-size:48px;color:#cbd5e1;margin-bottom:16px;"></i>
    <p style="color:#475569;font-weight:500;font-size:16px;">Station tidak ditemukan</p>
    <p style="color:#94a3b8;font-size:14px;margin-top:4px;">ID: {{ $id }}</p>
</div>
@else

<div style="position:relative;overflow:hidden;border-radius:20px;background:linear-gradient(135deg,#1e293b,#0f172a);padding:32px 36px;margin-bottom:20px;color:#fff;">
    <div style="position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div>
            <span style="display:inline-block;padding:4px 10px;border-radius:7px;background:rgba(255,255,255,0.1);font-family:'DM Mono',monospace;font-size:12px;margin-bottom:10px;">{{ $station['station_id'] }}</span>
            <h2 style="font-size:22px;font-weight:700;margin-bottom:8px;">{{ $station['station_name'] }}</h2>
            <p style="color:#94a3b8;font-size:13px;display:flex;align-items:center;gap:6px;">
                @php
                    $cond = $station['condition'];
                    $condIcon = match(true) {
                        str_contains($cond,'Lebat')  => 'fa-cloud-bolt',
                        str_contains($cond,'Sedang') => 'fa-cloud-showers-heavy',
                        str_contains($cond,'Ringan') => 'fa-cloud-rain',
                        str_contains($cond,'Lembap') => 'fa-smog',
                        str_contains($cond,'Kering') => 'fa-sun',
                        default                      => 'fa-cloud-sun',
                    };
                @endphp
                <i class="fa-solid {{ $condIcon }}"></i> {{ $cond }}
            </p>
        </div>
        <div style="text-align:right;">
            <p class="mono" style="font-size:52px;font-weight:700;line-height:1;">
                {{ $station['temperature_c'] ?? '–' }}<span style="font-size:22px;color:#64748b;font-weight:400;">°C</span>
            </p>
        </div>
    </div>
    <div style="position:absolute;right:-30px;bottom:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
    <i class="fa-solid fa-cloud-sun" style="position:absolute;top:20px;right:28px;font-size:80px;color:rgba(255,255,255,0.04);"></i>
</div>

{{-- Data Grid --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;">
    @php
    $metrics = [
        ['label'=>'Kelembapan',    'icon'=>'fa-droplet',         'color'=>'#3b82f6', 'bg'=>'#eff6ff', 'value'=> $station['humidity_pct']!==null ? $station['humidity_pct'].'%' : '–'],
        ['label'=>'Curah Hujan',   'icon'=>'fa-cloud-rain',      'color'=>'#0284c7', 'bg'=>'#f0f9ff', 'value'=> $station['rainfall_mm']!==null  ? $station['rainfall_mm'].' mm' : '–'],
        ['label'=>'Kecep. Angin',  'icon'=>'fa-wind',            'color'=>'#0d9488', 'bg'=>'#f0fdfa', 'value'=> $station['wind_speed_ms']!==null ? $station['wind_speed_ms'].' m/s' : '–'],
        ['label'=>'Arah Angin',    'icon'=>'fa-compass',         'color'=>'#7c3aed', 'bg'=>'#f5f3ff', 'value'=> $station['wind_direction_deg']!==null ? $station['wind_direction_deg'].'°' : '–'],
    ];
    @endphp
    @foreach($metrics as $m)
    <div class="card" style="text-align:center;">
        <div style="width:40px;height:40px;border-radius:10px;background:{{ $m['bg'] }};display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
            <i class="fa-solid {{ $m['icon'] }}" style="color:{{ $m['color'] }};font-size:16px;"></i>
        </div>
        <p class="mono" style="font-size:22px;font-weight:700;color:#0f172a;">{{ $m['value'] }}</p>
        <p style="font-size:12px;color:#94a3b8;margin-top:4px;">{{ $m['label'] }}</p>
    </div>
    @endforeach
</div>

<div class="card">
    <h3 style="font-weight:600;color:#0f172a;margin-bottom:16px;font-size:15px;display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-star" style="color:#f59e0b;"></i> Simpan ke Favorit
    </h3>
    @if($isFav)
    <div style="display:flex;align-items:center;gap:8px;color:#d97706;font-size:14px;font-weight:500;">
        <i class="fa-solid fa-circle-check" style="color:#22c55e;"></i>
        Station ini sudah ada di daftar favorit Anda.
        <a href="{{ route('weather.favorites') }}" style="margin-left:8px;color:#0284c7;text-decoration:none;font-weight:600;">Lihat Favorit →</a>
    </div>
    @else
    <form action="{{ route('weather.favorites.store') }}" method="POST" style="display:flex;align-items:flex-end;gap:14px;flex-wrap:wrap;">
        @csrf
        <input type="hidden" name="station_id"   value="{{ $station['station_id'] }}">
        <input type="hidden" name="station_name" value="{{ $station['station_name'] }}">
        <div style="flex:1;min-width:200px;">
            <label style="font-size:12px;font-weight:500;color:#94a3b8;display:block;margin-bottom:6px;">Catatan Lokasi (opsional)</label>
            <input type="text" name="location" placeholder="Contoh: dekat rumah"
                   style="width:100%;padding:10px 14px;border-radius:10px;border:1px solid #e2e8f0;font-size:14px;outline:none;box-sizing:border-box;font-family:'DM Sans',sans-serif;">
        </div>
        <button type="submit"
                style="padding:10px 20px;border-radius:10px;background:#f59e0b;color:#78350f;font-weight:600;font-size:14px;border:none;cursor:pointer;display:flex;align-items:center;gap:6px;">
            <i class="fa-solid fa-star"></i> Simpan Favorit
        </button>
    </form>
    @endif
</div>

@endif
@endsection
