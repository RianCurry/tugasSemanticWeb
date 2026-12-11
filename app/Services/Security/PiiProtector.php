<?php

namespace App\Services\Security;

use Illuminate\Support\Facades\Crypt;
use RuntimeException;

class PiiProtector
{
    public function encrypt(string $value): string
    {
        return Crypt::encryptString($value);
    }

    public function decrypt(string $payload): string
    {
        return Crypt::decryptString($payload);
    }

    public function fingerprint(string $value): string
    {
        $key = config('pao.pii.hmac_key');

        if (blank($key)) {
            throw new RuntimeException('PII_HMAC_KEY is not configured.');
        }

        return hash_hmac('sha256', $value, (string) $key);
    }
}
