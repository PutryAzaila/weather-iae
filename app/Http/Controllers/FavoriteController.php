<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFavoriteRequest;
use App\Models\Favorite;
use App\Services\WeatherService;
use Illuminate\Http\JsonResponse;
use Exception;

class FavoriteController extends Controller
{
    public function __construct(private WeatherService $weatherService) {}

    public function store(StoreFavoriteRequest $request): JsonResponse
    {
        $favorite = Favorite::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Stasiun berhasil disimpan ke favorit.',
            'data'    => $favorite,
        ], 201);
    }

    public function index(): JsonResponse
    {
        $favorites = Favorite::all();

        return response()->json([
            'success' => true,
            'total'   => $favorites->count(),
            'data'    => $favorites,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $favorite = Favorite::find($id);

        if (!$favorite) {
            return response()->json([
                'success' => false,
                'message' => 'Favorit tidak ditemukan.',
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => "Stasiun '{$favorite->station_name}' dihapus dari favorit.",
        ]);
    }

    public function weather(): JsonResponse
    {
        $favorites = Favorite::all();

        if ($favorites->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Belum ada stasiun favorit.',
                'data'    => [],
            ]);
        }

        try {
            $all    = $this->weatherService->getAllLatestReadings();
            $result = [];

            foreach ($favorites as $fav) {
                $result[] = [
                    'favorite_id'  => $fav->id,
                    'weather_data' => $all[$fav->station_id] ?? [
                        'station_id'   => $fav->station_id,
                        'station_name' => $fav->station_name,
                        'message'      => 'Data tidak tersedia di API.',
                    ],
                ];
            }

            return response()->json(['success' => true, 'data' => $result]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data cuaca.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
