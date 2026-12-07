<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Link: "/services/hotel" er moto site er page, ba "https://..." puro link.
 * javascript:, data:, //onno-site egula atkay.
 */
class SiteLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $v = (string) $value;
        $relative = preg_match('#^/(?!/)[A-Za-z0-9\-._~/?=&%\#]*$#', $v);
        $absolute = filter_var($v, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $v);

        if (! $relative && ! $absolute) {
            $fail('Use a page link like /services/hotel or a full https:// link.');
        }
    }
}
