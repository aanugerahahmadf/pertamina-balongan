<?php

namespace App\Http\Controllers;

use App\Models\Cctv;
use App\Services\FfmpegStreamService;
use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function start(Request $request, Cctv $cctv, FfmpegStreamService $service)
    {
        $url = $service->startStream($cctv);

        return response()->json(['hls' => $url]);
    }

    public function stop(Request $request, Cctv $cctv, FfmpegStreamService $service)
    {
        $service->stopStream($cctv);

        return response()->noContent();
    }

    public function snapshot(Request $request, Cctv $cctv, FfmpegStreamService $service)
    {
        $url = $service->takeSnapshot($cctv);

        return response()->json(['image' => $url]);
    }

    public function record(Request $request, Cctv $cctv, FfmpegStreamService $service)
    {
        $seconds = (int) $request->input('seconds', 30);
        $url = $service->recordClip($cctv, $seconds);

        return response()->json(['video' => $url]);
    }
}
