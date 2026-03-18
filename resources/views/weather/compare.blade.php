@extends('layouts.app')
@section('title', 'Compare Stations')
@section('page-title', 'Compare Stations')
@section('page-sub', 'Bandingkan cuaca dua stasiun secara langsung')

@section('content')

<div class="card" style="margin-bottom:20px;">
    <h3 style="font-weight:600;color:#0f172a;margin-bottom:16px;font-size:15px;display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-scale-balanced" style="color:#0284c7;"></i> Pilih Dua Stasiun
    </h3>
    <form method="GET" action="{{ route('weather.compare') }}" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:14px;">
        <div style="flex:1;min-width:200px;">
            <label style="font-size:12px;font-weight:500;color:#94a3b8;display:block;margin-bottom:6px;">Stasiun 1</label>
            <select name="station1" style="width:100%;padding:10px 14px;border-radius:10px;border:1px solid #e2e8f0;font-size:13px;background:#fff;outline:none;font-family:'DM Sans',sans-serif;">
                <option value="">-- Pilih Stasiun --</option>
                @foreach($stationList as $s)
                <option value="{{ $s['station_id'] }}" {{ $s1id == $s['station_id'] ? 'selected' : '' }}>
                    {{ $s['station_name'] }} ({{ $s['station_id'] }})
                </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:10px;color:#cbd5e1;font-size:18px;">
            <i class="fa-solid fa-right-left"></i>
        </div>

        <div style="flex:1;min-width:200px;">
            <label style="font-size:12px;font-weight:500;color:#94a3b8;display:block;margin-bottom:6px;">Stasiun 2</label>
            <select name="station2" style="width:100%;padding:10px 14px;border-radius:10px;border:1px solid #e2e8f0;font-size:13px;background:#fff;outline:none;font-family:'DM Sans',sans-serif;">
                <option value="">-- Pilih Stasiun --</option>
                @foreach($stationList as $s)
                <option value="{{ $s['station_id'] }}" {{ $s2id == $s['station_id'] ? 'selected' : '' }}>
                    {{ $s['station_name'] }} ({{ $s['station_id'] }})
                </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                style="padding:10px 22px;border-radius:10px;background:#0284c7;color:#fff;font-weight:600;font-size:14px;border:none;cursor:pointer;display:flex;align-items:center;gap:6px;font-family:'DM Sans',sans-serif;">
            <i class="fa-solid fa-magnifying-glass"></i> Bandingkan
        </button>
    </form>
</div>

@if($result)
<div style="display:grid;grid-template-columns:1fr 200px 1fr;gap:16px;align-items:start;">

    <div class="card" style="border:2px solid #bae6fd;">
        <span style="display:inline-block;padding:3px 10px;border-radius:6px;background:#e0f2fe;color:#0284c7;font-size:11px;font-weight:600;margin-bottom:12px;">
            <i class="fa-solid fa-tower-broadcast"></i> Stasiun 1
        </span>
        <h3 style="font-weight:700;color:#0f172a;font-size:17px;margin-bottom:16px;">{{ $result['s1']['station_name'] }}</h3>
        <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-temperature-half"></i> Suhu</span>
                <span class="mono" style="font-weight:600;">{{ $result['s1']['temperature_c'] ?? '–' }}°C</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-droplet"></i> Kelembapan</span>
                <span class="mono" style="font-weight:600;">{{ $result['s1']['humidity_pct'] ?? '–' }}%</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-cloud-rain"></i> Hujan</span>
                <span class="mono" style="font-weight:600;">{{ $result['s1']['rainfall_mm'] ?? '–' }} mm</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-wind"></i> Angin</span>
                <span class="mono" style="font-weight:600;">{{ $result['s1']['wind_speed_ms'] ?? '–' }} m/s</span>
            </div>
        </div>
    </div>

    <div class="card" style="background:#f8fafc;border:1px solid #e2e8f0;">
        <h3 style="font-weight:600;color:#94a3b8;font-size:10px;text-transform:uppercase;letter-spacing:0.1em;text-align:center;margin-bottom:14px;">Hasil</h3>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="border-radius:10px;background:#fff;border:1px solid #fee2e2;padding:11px 14px;">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:4px;display:flex;align-items:center;gap:5px;">
                    <i class="fa-solid fa-fire" style="color:#f97316;"></i> Lebih Panas
                </p>
                <p style="font-weight:600;font-size:12px;color:#0f172a;">{{ $result['hotter']['station_name'] }}</p>
            </div>
            <div style="border-radius:10px;background:#fff;border:1px solid #dbeafe;padding:11px 14px;">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:4px;display:flex;align-items:center;gap:5px;">
                    <i class="fa-solid fa-droplet" style="color:#3b82f6;"></i> Lebih Lembap
                </p>
                <p style="font-weight:600;font-size:12px;color:#0f172a;">{{ $result['more_humid']['station_name'] }}</p>
            </div>
            <div style="border-radius:10px;background:#fff;border:1px solid #bae6fd;padding:11px 14px;">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:4px;display:flex;align-items:center;gap:5px;">
                    <i class="fa-solid fa-cloud-showers-heavy" style="color:#38bdf8;"></i> Hujan Lebih Tinggi
                </p>
                <p style="font-weight:600;font-size:12px;color:#0f172a;">{{ $result['more_rain']['station_name'] }}</p>
            </div>
        </div>
    </div>

    <div class="card" style="border:2px solid #c7d2fe;">
        <span style="display:inline-block;padding:3px 10px;border-radius:6px;background:#e0e7ff;color:#4338ca;font-size:11px;font-weight:600;margin-bottom:12px;">
            <i class="fa-solid fa-tower-broadcast"></i> Stasiun 2
        </span>
        <h3 style="font-weight:700;color:#0f172a;font-size:17px;margin-bottom:16px;">{{ $result['s2']['station_name'] }}</h3>
        <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-temperature-half"></i> Suhu</span>
                <span class="mono" style="font-weight:600;">{{ $result['s2']['temperature_c'] ?? '–' }}°C</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-droplet"></i> Kelembapan</span>
                <span class="mono" style="font-weight:600;">{{ $result['s2']['humidity_pct'] ?? '–' }}%</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-cloud-rain"></i> Hujan</span>
                <span class="mono" style="font-weight:600;">{{ $result['s2']['rainfall_mm'] ?? '–' }} mm</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94a3b8;display:flex;align-items:center;gap:6px;"><i class="fa-solid fa-wind"></i> Angin</span>
                <span class="mono" style="font-weight:600;">{{ $result['s2']['wind_speed_ms'] ?? '–' }} m/s</span>
            </div>
        </div>
    </div>

</div>
@endif

@if(!$result && request()->filled('station1'))
<div class="card" style="text-align:center;padding:48px;">
    <p style="color:#94a3b8;font-size:14px;">Salah satu station tidak ditemukan. Coba pilih station lain.</p>
</div>
@endif

@endsection