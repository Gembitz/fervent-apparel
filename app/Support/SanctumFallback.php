<?php

namespace Laravel\Sanctum;

if (!trait_exists(HasApiTokens::class, false)) {
    trait HasApiTokens
    {
        public function tokens()
        {
            return collect();
        }

        public function createToken(string $name, array $abilities = ['*'], $expiresAt = null)
        {
            return (object) [
                'accessToken' => (object) ['name' => $name],
                'plainTextToken' => 'fallback-token-' . bin2hex(random_bytes(16)),
            ];
        }
    }
}

