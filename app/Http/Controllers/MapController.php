<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Building;

class MapController extends Controller
{
    public function data(Request $request)
    {
        $buildings = Building::with([
                'rooms' => function ($q) {
                    $q->select('id','building_id','name','latitude','longitude')
                        ->with(['cctvs:id,building_id,room_id,name,status']);
                },
                'cctvs:id,building_id,room_id,name,latitude,longitude,status',
            ])
            ->get(['id','name','latitude','longitude']);

        return response()->json([
            'buildings' => $buildings,
        ]);
    }

    public function locationData(Request $request)
    {
        $buildings = Building::withCount(['rooms', 'cctvs'])
            ->with([
                'rooms' => function ($q) {
                    $q->select('id','building_id','name')
                        ->with(['cctvs:id,building_id,room_id,name,status']);
                },
            ])
            ->get(['id','name']);

        return response()->json([
            'buildings' => $buildings,
        ]);
    }
}
