<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaUrlMediaMimesRule implements ValidationRule
{
    protected array $allowedMimes;

    public function __construct(array $allowedMimes = ['jpg', 'jpeg', 'png', 'webp'])
    {
        $this->allowedMimes = $allowedMimes;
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

        $ext = strtolower(pathinfo(parse_url($value, PHP_URL_PATH), PATHINFO_EXTENSION));

        if (! in_array($ext, $this->allowedMimes)) {
            $fail(__("form-requests.select_from_media_library.mimes", ['value' => $value, 'allowed' => implode(', ', $this->allowedMimes)]));
        }
    }
}
