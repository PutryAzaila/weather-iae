<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class WeatherService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('WEATHER_API_BASE_URL', 'https://api.data.gov.sg/v1/environment');
    }

    public function getAllLatestReadings(): array
    {
        $temperature = $this->fetchData('air-temperature');
        $humidity    = $this->fetchData('relative-humidity');
        $rainfall    = $this->fetchData('rainfall');
        $windDir     = $this->fetchData('wind-direction');
        $windSpeed   = $this->fetchData('wind-speed');

        $stations = $temperature['metadata']['stations'] ?? [];

        $tempMap      = $this->buildValueMap($temperature);
        $humidMap     = $this->buildValueMap($humidity);
        $rainMap      = $this->buildValueMap($rainfall);
        $windDirMap   = $this->buildValueMap($windDir);
        $windSpeedMap = $this->buildValueMap($windSpeed);

        $result = [];
        foreach ($stations as $station) {
            $id = $station['id'];
            $result[$id] = [
                'station_id'         => $id,
                'station_name'       => $station['name'],
                'location'           => $station['location'] ?? null,
                'temperature_c'      => $tempMap[$id] ?? null,
                'humidity_pct'       => $humidMap[$id] ?? null,
                'rainfall_mm'        => $rainMap[$id] ?? null,
                'wind_direction_deg' => $windDirMap[$id] ?? null,
                'wind_speed_ms'      => $windSpeedMap[$id] ?? null,
                'condition'          => $this->interpretCondition(
                    $rainMap[$id] ?? null,
                    $humidMap[$id] ?? null
                ),
            ];
        }

        return $result;
    }

    private function fetchData(string $endpoint): array
    {
        $response = Http::timeout(10)->get("{$this->baseUrl}/{$endpoint}");

        if ($response->failed()) {
            throw new Exception("Gagal mengambil data dari endpoint: {$endpoint}");
        }

        return $response->json();
    }

    private function buildValueMap(array $data): array
    {
        $readings = $data['items'][0]['readings'] ?? [];
        $map = [];
        foreach ($readings as $r) {
            $map[$r['station_id']] = $r['value'];
        }
        return $map;
    }

    public function interpretCondition(?float $rainfall, ?float $humidity): string
    {
        if ($rainfall === null && $humidity === null) {
            return 'Data tidak tersedia';
        }

        if ($rainfall !== null) {
            if ($rainfall > 10) return 'Hujan Lebat';
            if ($rainfall > 2)  return 'Hujan Sedang';
            if ($rainfall > 0)  return 'Hujan Ringan';
        }

        if ($humidity !== null) {
            if ($humidity > 90) return 'Sangat Lembap';
            if ($humidity > 75) return 'Lembap';
            if ($humidity > 60) return 'Normal';
            return 'Kering';
        }

        return 'Cerah';
    }
}
