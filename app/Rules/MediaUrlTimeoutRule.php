<?php
namespace App\Rules;

use Closure;
use Exception;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Log;

class MediaUrlTimeoutRule implements ValidationRule
{
    protected int $retryCount = 3;
    protected int $timeout    = 3;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        // Skip localhost URLs
        if (preg_match('/^(http:\/\/127\.0\.0\.1|http:\/\/localhost|https?:\/\/localhost)/i', $value)) {
            return;
        }

        $attempts = 0;
        $success  = false;

        while ($attempts < $this->retryCount) {
            try {
                $ctx     = stream_context_create(['http' => ['timeout' => $this->timeout]]);
                $content = @file_get_contents($value, false, $ctx);
                if ($content) {
                    $success = true;
                    break;
                }
            } catch (Exception $e) {
                Log::error("Media timeout rule failed.", [
                    'exception' => $e,
                ]);
            }
            $attempts++;
        }

        if (! $success) {
            $fail(__("form-requests.api.timeout", ['value' => $value]));
        }
    }
}
