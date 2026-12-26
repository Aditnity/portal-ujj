<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafeUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Kolom :attribute harus berupa URL yang valid.');

            return;
        }

        $url = trim($value);

        if ($url === '' || preg_match('/[\x00-\x1F\x7F\s]/', $url)) {
            $fail('Kolom :attribute harus berupa URL yang valid.');

            return;
        }

        if (str_starts_with($url, '/')) {
            if (str_starts_with($url, '//') || str_starts_with($url, '/\\')) {
                $fail('Kolom :attribute harus berupa URL http:// atau https:// yang valid atau path internal yang diawali satu /.');

                return;
            }

            return;
        }

        $parts = parse_url($url);
        $scheme = is_array($parts) && isset($parts['scheme']) ? strtolower($parts['scheme']) : null;
        $host = is_array($parts) ? ($parts['host'] ?? null) : null;

        if (
            $parts === false
            || ! in_array($scheme, ['http', 'https'], true)
            || ! is_string($host)
            || $host === ''
            || filter_var($url, FILTER_VALIDATE_URL) === false
        ) {
            $fail('Kolom :attribute harus berupa URL http:// atau https:// yang valid atau path internal yang diawali satu /.');

            return;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url) && $scheme === null) {
            $fail('Kolom :attribute harus berupa URL http:// atau https:// yang valid atau path internal yang diawali satu /.');
        }
    }
}
