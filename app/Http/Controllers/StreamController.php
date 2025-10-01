<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cctv;
use App\Services\FfmpegStreamService;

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
}
