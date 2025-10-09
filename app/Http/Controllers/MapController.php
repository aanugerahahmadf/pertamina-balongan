<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Building;

class MapController extends Controller
{
    public function data(Request $request)
    {
        // Return full attributes so UI can use marker_icon/icon_url and coordinates
        $buildings = Building::with([
                'rooms' => function ($q) {
                    $q->with(['cctvs']);
                },
                'cctvs',
            ])->get();

        return response()->json([
            'buildings' => $buildings,
        ]);
    }

    public function locationData(Request $request)
    {
        // Include full room & CCTV data (names, status, coordinates, marker icons)
        $buildings = Building::withCount(['rooms', 'cctvs'])
            ->with([
                'rooms' => function ($q) {
                    $q->with(['cctvs']);
                },
            ])->get();

        return response()->json([
            'buildings' => $buildings,
        ]);
    }
}
