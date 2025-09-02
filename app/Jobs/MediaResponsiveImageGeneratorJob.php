<?php
namespace App\Jobs;

use App\Models\Media;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\Conversions\ConversionCollection;
use Spatie\MediaLibrary\ResponsiveImages\ResponsiveImageGenerator;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class MediaResponsiveImageGeneratorJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels , IsMonitored;

    public $media;
    public $fail_limit              = 3;
    public $uniqueFor               = 4500;
    public $deleteWhenMissingModels = true;

    public function __construct(Media $media)
    {
        $this->media      = $media;
        $this->fail_limit = env('QUEUE_FAIL_LIMIT', 3);
    }

    public function progressCooldown(): int
    {
        return 10;
    }

    public function uniqueId()
    {
        return $this->media->slug . '-' . $this->media->id . '-' . Str::random(15) . '-' . time();
    }

    public function retryAfter()
    {
        return 60;
    }

    public function backoff()
    {
        return [61, 123, 185];
    }

    public function handle(): void
    {
        try {
            if ((strpos($this->media->mime_type, 'image/') !== false) && ! (Str::contains($this->media->model_type, "Advertisement"))) {
                $responsiveImageGenerator = app(ResponsiveImageGenerator::class);
                $responsiveImageGenerator->generateResponsiveImages($this->media);

                $conversionCollections = ConversionCollection::createForMedia($this->media);
                foreach($conversionCollections as $perConvertion){
                    $baseImagePath = $this->media->getPath($perConvertion->getName());
                    $responsiveImageGenerator->generateResponsiveImagesForConversion($this->media, $perConvertion, $baseImagePath);
                }

            }
        } catch (Exception $ex) {
            Log::error('Media reponsive cached job error: ' . $ex->getMessage());
        }
    }

}
