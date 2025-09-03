<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaUrlMediaDimensionsRule implements ValidationRule
{
    protected array $dimensions;

    public function __construct(array $dimensions = [])
    {
        $this->dimensions = $dimensions;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        // Skip localhost URLs
        if (preg_match('/^(http:\/\/127\.0\.0\.1|http:\/\/localhost|https?:\/\/localhost)/i', $value)) {
            return;
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'media_validation');
        file_put_contents($tmpFile, @file_get_contents($value));
        $imageInfo = @getimagesize($tmpFile);
        unlink($tmpFile);

        $width  = $imageInfo[0];
        $height = $imageInfo[1];

        if (! $imageInfo) {
            $fail(__("form-requests.select_from_media_library.image", [
                'value'      => $value,
                'ratio'      => $this->dimensions['ratio'] ?? null,
                'min_width'  => $this->dimensions['min_width'] ?? null,
                'min_height' => $this->dimensions['min_height'] ?? null,
            ]));
            return;
        }

        if (isset($this->dimensions['min_width']) && $width < $this->dimensions['min_width']) {
            $fail(__("form-requests.select_from_media_library.dimensions", [
                'value'      => $value,
                'ratio'      => $this->dimensions['ratio'] ?? null,
                'min_width'  => $this->dimensions['min_width'] ?? null,
                'min_height' => $this->dimensions['min_height'] ?? null,
            ]));
            return;
        }

        if (isset($this->dimensions['min_height']) && $height < $this->dimensions['min_height']) {
            $fail(__("form-requests.select_from_media_library.dimensions", [
                'value'      => $value,
                'ratio'      => $this->dimensions['ratio'] ?? null,
                'min_width'  => $this->dimensions['min_width'] ?? null,
                'min_height' => $this->dimensions['min_height'] ?? null,
            ]));
            return;
        }

        if (isset($this->dimensions['ratio'])) {
            $ratio = $width / $height;
            if (abs($ratio - $this->dimensions['ratio']) > 0.01) {
                $fail(__("form-requests.select_from_media_library.dimensions", [
                    'value'      => $value,
                    'ratio'      => $this->dimensions['ratio'] ?? null,
                    'min_width'  => $this->dimensions['min_width'] ?? null,
                    'min_height' => $this->dimensions['min_height'] ?? null,
                ]));
            }
        }
    }
}
