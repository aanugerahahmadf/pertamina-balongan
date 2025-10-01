<?php

namespace App\Services;

use App\Models\Cctv;
use App\Events\CctvStatusUpdated;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class FfmpegStreamService
{
    public function startStream(Cctv $cctv): string
    {
        $outputDir = public_path('live');
        if (! is_dir($outputDir)) {
            mkdir($outputDir, 0775, true);
        }

        $safeSlug = 'cctv_'.$cctv->id;
        $playlistPath = $outputDir.DIRECTORY_SEPARATOR.$safeSlug.'.m3u8';
        $segmentPath = $outputDir.DIRECTORY_SEPARATOR.$safeSlug.'_%03d.ts';

        $ffmpeg = config('services.ffmpeg.binary', 'ffmpeg');

        // HLS low-latency tuned settings
        $args = [
            $ffmpeg,
            '-rtsp_transport', 'tcp',
            '-i', $cctv->ip_rtsp,
            '-c:v', 'copy',
            '-c:a', 'aac',
            '-f', 'hls',
            '-hls_time', '2',
            '-hls_list_size', '6',
            '-hls_flags', 'delete_segments+program_date_time',
            '-hls_segment_filename', $segmentPath,
            $playlistPath,
        ];

        $process = new Process($args);
        $process->setTimeout(null);
        $process->setIdleTimeout(null);

        // Run in background by starting asynchronously
        $process->start(function ($type, $buffer) use ($cctv) {
            if ($type === Process::ERR) {
                Log::channel('daily')->error('FFmpeg error for CCTV '.$cctv->id.': '.$buffer);
            }
        });

        $cctv->update([
            'hls_path' => '/live/'.$safeSlug.'.m3u8',
            'status' => Cctv::STATUS_ONLINE,
            'last_seen_at' => now(),
        ]);

        CctvStatusUpdated::dispatch($cctv->fresh());

        return '/live/'.$safeSlug.'.m3u8';
    }

    public function stopStream(Cctv $cctv): void
    {
        // Best-effort: delete playlist and segments for this CCTV
        $safeSlug = 'cctv_'.$cctv->id;
        $glob = public_path('live'.DIRECTORY_SEPARATOR.$safeSlug.'*');
        foreach (glob($glob) as $file) {
            @unlink($file);
        }

        $cctv->update([
            'status' => Cctv::STATUS_OFFLINE,
        ]);

        CctvStatusUpdated::dispatch($cctv->fresh());
    }
}


