<?php

namespace App\Services;

use App\Contracts\Services\DataForSeoDataServiceContract;
use Illuminate\Support\Facades\Cache;

class DataForSeoDataService implements DataForSeoDataServiceContract
{
    private const BLOCKED_COUNTRIES = ['RU','BY'];
    /**
     * @var string
     */
    private string $languagesPath;

    /**
     * @var string
     */
    private string $locationsPath;

    public function __construct()
    {
        $basePath = storage_path('app/dataforseo');

        $this->languagesPath = $basePath . '/languages.csv';
        $this->locationsPath = $basePath . '/locations.csv';
    }

    /**
     * @return array
     */
    public function getLanguages(): array
    {
        return Cache::rememberForever('dataforseo.languages', function () {

            if (!file_exists($this->languagesPath)) {
                return [];
            }

            $rows = array_map('str_getcsv', file($this->languagesPath));
            $header = array_shift($rows);

            $languages = [];

            foreach ($rows as $row) {

                $data = array_combine($header, $row);

                $languages[] = [
                    'name' => $data['language_name'],
                    'code' => $data['language_code'],
                ];
            }

            usort($languages, fn($a, $b) => strcmp($a['name'], $b['name']));

            foreach ($languages as $key => $language) {

                if ($language['name'] === 'English') {

                    unset($languages[$key]);
                    array_unshift($languages, $language);

                    break;
                }
            }

            return array_values($languages);
        });
    }

    /**
     * @param string $query
     * @return array
     */
    public function searchLocations(string $query): array
    {
        if (strlen($query) < 2) {
            return [];
        }

        if (!file_exists($this->locationsPath)) {
            return [];
        }

        $handle = fopen($this->locationsPath, 'r');

        $header = fgetcsv($handle);

        $results = [];

        while (($row = fgetcsv($handle)) !== false) {

            $data = array_combine($header, $row);

            if (in_array($data['country_iso_code'], self::BLOCKED_COUNTRIES)) {
                continue;
            }

            if (stripos($data['location_name'], $query) !== false) {

                $results[] = [
                    'name' => $data['location_name'],
                    'code' => $data['location_code'],
                ];

                if (count($results) >= 10) {
                    break;
                }
            }
        }
        fclose($handle);

        return $results;
    }

    /**
     * @return array
     */
    private function getLocations(): array
    {
        return Cache::rememberForever('dataforseo.locations', function () {

            if (!file_exists($this->locationsPath)) {
                return [];
            }

            $rows = array_map('str_getcsv', file($this->locationsPath));
            $header = array_shift($rows);

            $locations = [];

            foreach ($rows as $row) {

                $data = array_combine($header, $row);

                $locations[] = [
                    'name' => $data['location_name'],
                    'code' => $data['location_code'],
                ];
            }

            return $locations;
        });
    }
}
