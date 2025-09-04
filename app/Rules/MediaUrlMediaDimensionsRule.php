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

        // Download the file temporarily
        $tmpFile = tempnam(sys_get_temp_dir(), 'media_validation');
        if (!@file_put_contents($tmpFile, @file_get_contents($value))) {
            $fail($this->getFailMessage($value));
            return;
        }

        $imageInfo = @getimagesize($tmpFile);
        unlink($tmpFile);

        if (! $imageInfo) {
            $fail($this->getFailMessage($value));
            return;
        }

        $width  = $imageInfo[0];
        $height = $imageInfo[1];

        // Check minimum width
        if (isset($this->dimensions['min_width']) && $width < $this->dimensions['min_width']) {
            $fail($this->getFailMessage($value));
            return;
        }

        // Check minimum height
        if (isset($this->dimensions['min_height']) && $height < $this->dimensions['min_height']) {
            $fail($this->getFailMessage($value));
            return;
        }

        // Check ratio
        if (isset($this->dimensions['ratio'])) {
            $expectedRatio = $this->parseRatio($this->dimensions['ratio']);
            $actualRatio = $width / $height;

            // Allow small tolerance
            if (abs($actualRatio - $expectedRatio) > 0.01) {
                $fail($this->getFailMessage($value));
            }
        }
    }

    protected function parseRatio(mixed $ratio): float
    {
        if (is_string($ratio) && strpos($ratio, ':') !== false) {
            [$w, $h] = explode(':', $ratio);
            return floatval($w) / floatval($h);
        }

        return floatval($ratio);
    }

    protected function getFailMessage(string $value): string
    {
        return __("form-requests.select_from_media_library.dimensions", [
            'value'      => $value,
            'ratio'      => $this->dimensions['ratio'] ?? null,
            'min_width'  => $this->dimensions['min_width'] ?? null,
            'min_height' => $this->dimensions['min_height'] ?? null,
        ]);
    }
}
