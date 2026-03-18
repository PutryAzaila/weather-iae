<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Exception;

class DashboardController extends Controller
{
    public function __construct(private WeatherService $weather) {}

    public function dashboard()
    {
        try {
            $all = array_values($this->weather->getAllLatestReadings());

            $temps  = array_filter(array_column($all, 'temperature_c'), fn($v) => $v !== null);
            $humids = array_filter(array_column($all, 'humidity_pct'),  fn($v) => $v !== null);

            $summary = [
                'avg_temp'  => count($temps)  ? round(array_sum($temps)  / count($temps),  1) : null,
                'avg_humid' => count($humids) ? round(array_sum($humids) / count($humids), 1) : null,
                'hottest'   => collect($all)->filter(fn($s) => $s['temperature_c'] !== null)->sortByDesc('temperature_c')->first(),
                'wettest'   => collect($all)->filter(fn($s) => $s['rainfall_mm'] !== null)->sortByDesc('rainfall_mm')->first(),
                'total'     => count($all),
            ];

            $preview = array_slice($all, 0, 6);

            return view('weather.dashboard', compact('summary', 'preview', 'all'));
        } catch (Exception $e) {
            return view('weather.dashboard', [
                'error'   => $e->getMessage(),
                'summary' => null,
                'preview' => [],
                'all'     => [],
            ]);
        }
    }

    public function stations()
    {
        try {
            $stations = array_values($this->weather->getAllLatestReadings());
            return view('weather.stations', compact('stations'));
        } catch (Exception $e) {
            return view('weather.stations', ['error' => $e->getMessage(), 'stations' => []]);
        }
    }

    public function detail(string $id)
    {
        try {
            $all     = $this->weather->getAllLatestReadings();
            $station = $all[$id] ?? null;
            $isFav   = Favorite::where('station_id', $id)->exists();
            return view('weather.detail', compact('station', 'isFav', 'id'));
        } catch (Exception $e) {
            return view('weather.detail', [
                'error'   => $e->getMessage(),
                'station' => null,
                'isFav'   => false,
                'id'      => $id,
            ]);
        }
    }

    public function compare(Request $request)
    {
        $result = null;
        $all    = [];
        $error  = null;

        try {
            $all = $this->weather->getAllLatestReadings();

            if ($request->filled('station1') && $request->filled('station2')) {
                $s1 = $all[$request->station1] ?? null;
                $s2 = $all[$request->station2] ?? null;

                if ($s1 && $s2) {
                    $result = [
                        's1'         => $s1,
                        's2'         => $s2,
                        'hotter'     => ($s1['temperature_c'] ?? 0) >= ($s2['temperature_c'] ?? 0) ? $s1 : $s2,
                        'more_humid' => ($s1['humidity_pct']  ?? 0) >= ($s2['humidity_pct']  ?? 0) ? $s1 : $s2,
                        'more_rain'  => ($s1['rainfall_mm']   ?? 0) >= ($s2['rainfall_mm']   ?? 0) ? $s1 : $s2,
                    ];
                }
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        return view('weather.compare', [
            'stationList' => array_values($all),
            'result'      => $result,
            'error'       => $error,
            's1id'        => $request->station1 ?? null,
            's2id'        => $request->station2 ?? null,
        ]);
    }

    public function favorites()
    {
        $favs        = Favorite::all();
        $error       = null;
        $weatherData = [];

        if ($favs->isNotEmpty()) {
            try {
                $all = $this->weather->getAllLatestReadings();
                foreach ($favs as $fav) {
                    $weatherData[$fav->station_id] = $all[$fav->station_id] ?? null;
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        return view('weather.favorites', compact('favs', 'weatherData', 'error'));
    }

    public function storeFavorite(Request $request)
    {
        $request->validate([
            'station_id'   => 'required|string|unique:favorites,station_id',
            'station_name' => 'required|string',
            'location'     => 'nullable|string',
        ]);

        Favorite::create($request->only('station_id', 'station_name', 'location'));

        return redirect()->route('weather.favorites')
            ->with('success', "Station {$request->station_name} ditambahkan ke favorit!");
    }

    public function destroyFavorite(int $id)
    {
        $fav  = Favorite::findOrFail($id);
        $name = $fav->station_name;
        $fav->delete();

        return redirect()->route('weather.favorites')
            ->with('success', "Station {$name} dihapus dari favorit.");
    }
}
