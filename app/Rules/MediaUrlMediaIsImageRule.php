<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaUrlMediaIsImageRule implements ValidationRule
{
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

        if (! $imageInfo) {
            $fail(__("form-requests.select_from_media_library.image", ['value' => $value]));
        }
    }
}
