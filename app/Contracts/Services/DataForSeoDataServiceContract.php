<?php

namespace App\Contracts\Services;

interface DataForSeoDataServiceContract
{
    /**
     * @return array
     */
    public function getLanguages(): array;

    /**
     * @param string $query
     * @return array
     */
    public function searchLocations(string $query): array;
}
