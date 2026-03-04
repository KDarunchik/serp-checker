<?php

namespace App\DataTransferObjects;

class CheckSerpRankDTO
{
    public readonly string $keyword;
    public readonly string $domain;
    public readonly int $locationCode;
    public readonly string $languageCode;
    public function __construct(
        string $keyword,
        string $domain,
        int $locationCode,
        string $languageCode
    ) {
        $this->keyword = $keyword;
        $this->domain = self::normalizeDomain($domain);
        $this->locationCode = $locationCode;
        $this->languageCode = $languageCode;
    }

    private static function normalizeDomain(string $domain): string
    {
        $domain = strtolower(trim($domain));

        $domain = preg_replace('#^https?://#', '', $domain);

        $domain = preg_replace('#^www\.#', '', $domain);

        $domain = explode('?', $domain)[0];

        $domain = rtrim($domain, '/');

        return $domain;
    }
}
