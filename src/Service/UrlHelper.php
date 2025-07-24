<?php

namespace App\Service;

use App\Entity\Invitation;

class UrlHelper
{
    public function __construct()
    {
    }

    public function extractHashFromUrl(string $signedUrl): ?string
    {
        $urlParts = parse_url($signedUrl);
        if (empty($urlParts['query'])) {
            return null;
        }

        parse_str($urlParts['query'], $queryParams);

        return $queryParams['_hash'] ?? null;
    }
}
