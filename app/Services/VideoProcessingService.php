<?php

namespace App\Services;

use App\Models\Sound;
use App\Models\Video;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class VideoProcessingService
{
    public function process(Video $video): void
    {
        $inputPath = Storage::disk('local')->path($video->video_path);

        if (! is_file($inputPath)) {
            $inputPath = Storage::disk('public')->path($video->video_path);
        }
        $outputRelativePath = 'videos/'.$video->slug.'.mp4';
        $thumbnailRelativePath = 'thumbnails/'.$video->slug.'.jpg';
        $outputPath = Storage::disk('public')->path($outputRelativePath);
        $thumbnailPath = Storage::disk('public')->path($thumbnailRelativePath);
        $outputTempPath = $outputPath.'.tmp'.Str::random(6).'.mp4';

        Storage::disk('public')->makeDirectory('videos');
        Storage::disk('public')->makeDirectory('thumbnails');
        Storage::disk('public')->makeDirectory('sounds');

        $video->loadMissing('sound');

        $meta = $this->probe($inputPath);
        $orientation = $this->resolveOrientation($meta['width'], $meta['height']);
        $isReel = $orientation === 'vertical';

        $soundInput = $this->resolveSoundAudioPath($video);
        $soundInputPath = $soundInput['path'] ?? null;

        $this->run($this->buildEncodeCommand(
            $inputPath,
            $soundInputPath,
            $meta,
            $video,
            $isReel,
            $outputTempPath,
        ));

        if ($soundInput && $soundInput['temp']) {
            @unlink($soundInput['path']);
        }

        @rename($outputTempPath, $outputPath);

        $thumbnailSecond = max(1, (int) floor(($meta['duration'] ?: 1) * 0.5));

        $this->run([
            config('services.ffmpeg.path'),
            '-y',
            '-ss',
            (string) $thumbnailSecond,
            '-i',
            $inputPath,
            '-strict',
            'unofficial',
            '-frames:v',
            '1',
            $thumbnailPath,
        ]);

        $video->update([
            'video_path' => $outputRelativePath,
            'thumbnail_path' => $thumbnailRelativePath,
            'duration' => (int) round($meta['duration']),
            'width' => $meta['width'],
            'height' => $meta['height'],
            'aspect_ratio' => $meta['height'] > 0 ? round($meta['width'] / $meta['height'], 4) : 1,
            'orientation' => $orientation,
            'is_reel' => $isReel,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->extractSoundFromVideo($video, $outputPath);
        $this->syncSoundUsage($video);
    }

    public function createOrAttachSound(Video $video, ?int $soundId, ?string $soundTitle, bool $forceCustomSound = false): ?int
    {
        if ($soundId) {
            return $soundId;
        }

        if (! $forceCustomSound && ! $soundTitle) {
            return null;
        }

        $title = $soundTitle ?: 'Suono originale di @'.$video->user->username;
        $baseSlug = Str::slug($title) ?: 'custom-sound';
        $sound = Sound::query()->create([
            'title' => $title,
            'slug' => $baseSlug.'-'.Str::random(6),
            'creator_name' => $video->user->username,
        ]);

        return $sound->id;
    }

    private function buildEncodeCommand(
        string $inputPath,
        ?string $soundInputPath,
        array $meta,
        Video $video,
        bool $isReel,
        string $outputPath,
    ): array {
        $ffmpeg = config('services.ffmpeg.path');
        $originalVolume = (int) ($video->original_volume ?? 100);
        $soundVolume = (int) ($video->sound_volume ?? 100);

        $args = [$ffmpeg, '-y', '-i', $inputPath];

        if (! $soundInputPath) {
            // No added sound: keep the original audio untouched.
            return array_merge($args, [
                '-c:v', 'libx264', '-preset', 'medium', '-crf', $isReel ? '24' : '22',
                '-c:a', 'aac',
                '-movflags', '+faststart',
                $outputPath,
            ]);
        }

        // Added sound present: loop it so it covers the whole video.
        $args[] = '-stream_loop';
        $args[] = '-1';
        $args[] = '-i';
        $args[] = $soundInputPath;

        $args = array_merge($args, [
            '-c:v', 'libx264', '-preset', 'medium', '-crf', $isReel ? '24' : '22',
            '-c:a', 'aac',
            '-movflags', '+faststart',
        ]);

        if ($meta['has_audio']) {
            // Mix the reel's original audio with the added sound.
            $filter = sprintf(
                '[0:a]%s,aresample=44100,aformat=channel_layouts=stereo[a0];'
                .'[1:a]%s,aresample=44100,aformat=channel_layouts=stereo[a1];'
                .'[a0][a1]amix=inputs=2:duration=first:dropout_transition=0[a]',
                $this->volumeArg($originalVolume, true),
                $this->volumeArg($soundVolume, true),
            );

            $args[] = '-filter_complex';
            $args[] = $filter;
            $args[] = '-map';
            $args[] = '0:v';
            $args[] = '-map';
            $args[] = '[a]';
        } else {
            // Video has no audio stream: use only the added sound.
            $args[] = '-map';
            $args[] = '0:v';
            $args[] = '-map';
            $args[] = '1:a';
            $args[] = '-af';
            $args[] = $this->volumeArg($soundVolume, true);
            $args[] = '-shortest';
        }

        return array_merge($args, [$outputPath]);
    }

    private function resolveSoundAudioPath(Video $video): ?array
    {
        if ($video->sound_stream_url) {
            $temp = $this->downloadSoundStream($video->sound_stream_url);

            if (! $temp) {
                return null;
            }

            $sound = $video->sound;

            if ($sound && ! $sound->audio_path) {
                $this->persistSoundAudio($sound, $temp);

                return ['path' => Storage::disk('public')->path($sound->audio_path), 'temp' => false];
            }

            return ['path' => $temp, 'temp' => true];
        }

        $sound = $video->sound;
        if ($sound && $sound->audio_path) {
            return ['path' => Storage::disk('public')->path($sound->audio_path), 'temp' => false];
        }

        return null;
    }

    private function persistSoundAudio(Sound $sound, string $sourcePath): void
    {
        $relativePath = 'sounds/'.$sound->slug.'.mp3';
        $outputPath = Storage::disk('public')->path($relativePath);

        $this->run([
            config('services.ffmpeg.path'),
            '-y',
            '-i',
            $sourcePath,
            '-vn',
            '-acodec',
            'libmp3lame',
            '-q:a',
            '3',
            $outputPath,
        ]);

        $sound->update(['audio_path' => $relativePath]);
    }

    private function downloadSoundStream(string $url): ?string
    {
        $tempPath = null;

        try {
            $tempPath = tempnam(sys_get_temp_dir(), 'sound_mix_');

            $response = Http::timeout(90)
                ->withOptions(['verify' => false, 'sink' => $tempPath])
                ->get($url);

            if (! $response->successful() || ! file_exists($tempPath) || filesize($tempPath) < 1024) {
                @unlink($tempPath);

                return null;
            }

            if (! $this->hasAudioStream($tempPath)) {
                @unlink($tempPath);

                return null;
            }

            return $tempPath;
        } catch (\Throwable $throwable) {
            logger()->warning('Sound stream download failed: '.$throwable->getMessage());

            if ($tempPath) {
                @unlink($tempPath);
            }

            return null;
        }
    }

    private function hasAudioStream(string $path): bool
    {
        $process = new Process([
            config('services.ffmpeg.ffprobe'),
            '-v',
            'error',
            '-select_streams',
            'a',
            '-show_entries',
            'stream=codec_type',
            '-of',
            'json',
            $path,
        ]);

        $process->run();

        $payload = json_decode($process->getOutput(), true);

        return ! empty($payload['streams'] ?? []);
    }

    private function extractSoundFromVideo(Video $video, string $videoOutputPath): void
    {
        if (! $video->sound_id) {
            return;
        }

        $sound = Sound::query()->find($video->sound_id);
        if (! $sound || $sound->audio_path) {
            return;
        }

        $soundRelativePath = 'sounds/'.$video->slug.'.mp3';
        $soundOutputPath = Storage::disk('public')->path($soundRelativePath);

        $this->run([
            config('services.ffmpeg.path'),
            '-y',
            '-i',
            $videoOutputPath,
            '-vn',
            '-acodec',
            'libmp3lame',
            '-q:a',
            '3',
            $soundOutputPath,
        ]);

        $sound->update([
            'audio_path' => $soundRelativePath,
            'duration' => $video->duration ?: null,
        ]);
    }

    private function syncSoundUsage(Video $video): void
    {
        if (! $video->sound_id) {
            return;
        }

        $sound = Sound::query()->find($video->sound_id);
        if (! $sound) {
            return;
        }

        $uses = Video::query()
            ->published()
            ->where('sound_id', $sound->id)
            ->count();

        $sound->update(['uses_count' => $uses]);
    }

    private function probe(string $inputPath): array
    {
        $process = new Process([
            config('services.ffmpeg.ffprobe'),
            '-v',
            'error',
            '-show_entries',
            'stream=codec_type,width,height:format=duration',
            '-of',
            'json',
            $inputPath,
        ]);

        $process->mustRun();

        $payload = json_decode($process->getOutput(), true);
        $streams = $payload['streams'] ?? [];
        $videoStream = collect($streams)->first(
            fn ($stream) => ($stream['codec_type'] ?? '') === 'video'
        ) ?? [];
        $hasAudio = collect($streams)->contains(
            fn ($stream) => ($stream['codec_type'] ?? '') === 'audio'
        );

        return [
            'width' => (int) ($videoStream['width'] ?? 0),
            'height' => (int) ($videoStream['height'] ?? 0),
            'duration' => (float) ($payload['format']['duration'] ?? 0),
            'has_audio' => $hasAudio,
        ];
    }

    private function resolveOrientation(int $width, int $height): string
    {
        return match (true) {
            $height > $width => 'vertical',
            $width > $height => 'horizontal',
            default => 'square',
        };
    }

    private function volumeArg(int $volume): string
    {
        $volume = max(0, min(200, $volume));
        $gain = round($volume / 100, 3);

        return 'volume='.number_format($gain, 3, '.', '');
    }

    private function run(array $command): void
    {
        $process = new Process($command);
        $process->setTimeout(3600);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
    }
}
