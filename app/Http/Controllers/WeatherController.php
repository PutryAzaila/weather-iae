<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class WeatherController extends Controller
{
    public function __construct(private WeatherService $weatherService) {}

    public function latest(): JsonResponse
    {
        try {
            $data = $this->weatherService->getAllLatestReadings();

            return response()->json([
                'success'        => true,
                'total_stations' => count($data),
                'data'           => array_values($data),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function byStation(string $stationId): JsonResponse
    {
        try {
            $all = $this->weatherService->getAllLatestReadings();

            if (!isset($all[$stationId])) {
                return response()->json([
                    'success' => false,
                    'message' => "Station '{$stationId}' tidak ditemukan.",
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $all[$stationId],
            ]);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function summary(): JsonResponse
    {
        try {
            $all = array_values($this->weatherService->getAllLatestReadings());

            $temps  = array_filter(array_column($all, 'temperature_c'), fn($v) => $v !== null);
            $humids = array_filter(array_column($all, 'humidity_pct'),  fn($v) => $v !== null);

            $avgTemp  = count($temps)  ? round(array_sum($temps)  / count($temps),  2) : null;
            $avgHumid = count($humids) ? round(array_sum($humids) / count($humids), 2) : null;

            $hottest = collect($all)
                ->filter(fn($s) => $s['temperature_c'] !== null)
                ->sortByDesc('temperature_c')
                ->first();

            $wettest = collect($all)
                ->filter(fn($s) => $s['rainfall_mm'] !== null)
                ->sortByDesc('rainfall_mm')
                ->first();

            return response()->json([
                'success' => true,
                'summary' => [
                    'average_temperature_c' => $avgTemp,
                    'average_humidity_pct'  => $avgHumid,
                    'hottest_station' => $hottest ? [
                        'station_id'    => $hottest['station_id'],
                        'station_name'  => $hottest['station_name'],
                        'temperature_c' => $hottest['temperature_c'],
                    ] : null,
                    'wettest_station' => $wettest ? [
                        'station_id'   => $wettest['station_id'],
                        'station_name' => $wettest['station_name'],
                        'rainfall_mm'  => $wettest['rainfall_mm'],
                    ] : null,
                ],
            ]);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function extreme(): JsonResponse
    {
        try {
            $all = collect(array_values($this->weatherService->getAllLatestReadings()));

            return response()->json([
                'success' => true,
                'extreme' => [
                    'temperature' => [
                        'highest' => $this->pickExtreme($all, 'temperature_c', 'max'),
                        'lowest'  => $this->pickExtreme($all, 'temperature_c', 'min'),
                    ],
                    'humidity' => [
                        'highest' => $this->pickExtreme($all, 'humidity_pct', 'max'),
                        'lowest'  => $this->pickExtreme($all, 'humidity_pct', 'min'),
                    ],
                    'rainfall' => [
                        'highest' => $this->pickExtreme($all, 'rainfall_mm', 'max'),
                    ],
                    'wind_speed' => [
                        'fastest' => $this->pickExtreme($all, 'wind_speed_ms', 'max'),
                    ],
                ],
            ]);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function compare(Request $request): JsonResponse
    {
        $request->validate([
            'station1' => 'required|string',
            'station2' => 'required|string',
        ]);

        try {
            $all  = $this->weatherService->getAllLatestReadings();
            $s1id = $request->query('station1');
            $s2id = $request->query('station2');

            if (!isset($all[$s1id])) {
                return response()->json(['success' => false, 'message' => "Station '{$s1id}' tidak ditemukan."], 404);
            }
            if (!isset($all[$s2id])) {
                return response()->json(['success' => false, 'message' => "Station '{$s2id}' tidak ditemukan."], 404);
            }

            $s1 = $all[$s1id];
            $s2 = $all[$s2id];

            return response()->json([
                'success'    => true,
                'station_1'  => $s1,
                'station_2'  => $s2,
                'comparison' => [
                    'hotter_station' => ($s1['temperature_c'] !== null && $s2['temperature_c'] !== null)
                        ? ($s1['temperature_c'] >= $s2['temperature_c'] ? $s1['station_name'] : $s2['station_name'])
                        : 'Data tidak tersedia',
                    'more_humid_station' => ($s1['humidity_pct'] !== null && $s2['humidity_pct'] !== null)
                        ? ($s1['humidity_pct'] >= $s2['humidity_pct'] ? $s1['station_name'] : $s2['station_name'])
                        : 'Data tidak tersedia',
                    'more_rain_station' => ($s1['rainfall_mm'] !== null && $s2['rainfall_mm'] !== null)
                        ? ($s1['rainfall_mm'] >= $s2['rainfall_mm'] ? $s1['station_name'] : $s2['station_name'])
                        : 'Data tidak tersedia',
                ],
            ]);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    private function pickExtreme($collection, string $field, string $type): ?array
    {
        $filtered = $collection->filter(fn($s) => $s[$field] !== null);
        if ($filtered->isEmpty()) return null;

        $station = $type === 'max'
            ? $filtered->sortByDesc($field)->first()
            : $filtered->sortBy($field)->first();

        return [
            'station_id'   => $station['station_id'],
            'station_name' => $station['station_name'],
            $field         => $station[$field],
        ];
    }

    private function errorResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data dari API eksternal.',
            'error'   => $message,
        ], 500);
    }
}
