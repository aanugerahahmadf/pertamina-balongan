<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Building, Room, Cctv};

class CctvSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure a building exists
        $building = Building::first() ?? Building::create([
            'name' => 'Main Control Room',
            'latitude' => -6.37025,
            'longitude' => 108.32925,
        ]);

        // Ensure a room exists under the building
        $room = Room::where('building_id', $building->id)->first() ?? Room::create([
            'building_id' => $building->id,
            'name' => 'Room A',
            'latitude' => $building->latitude,
            'longitude' => $building->longitude,
        ]);

        // Create or update the CCTV with provided RTSP credentials
        $rtsp = 'rtsp://admin:password.123@10.56.236.10/streaming/channels/';

        Cctv::updateOrCreate(
            ['ip_rtsp' => $rtsp],
            [
                'building_id' => $building->id,
                'room_id' => $room->id,
                'name' => 'CCTV-10',
                'status' => 'offline',
                'latitude' => $room->latitude,
                'longitude' => $room->longitude,
                'hls_path' => null,
            ]
        );
    }
}


