<?php

namespace App\Services;

use App\Contracts\Services\DataForSeoServiceContract;
use App\DataTransferObjects\CheckSerpRankDTO;
use Illuminate\Support\Facades\Http;

class DataForSeoService implements DataForSeoServiceContract
{
    /**
     * @var string
     */
    private string $base_url;

    /**
     * @var string
     */
    private string $login;

    /**
     * @var string
     */
    private string $password;

    /**
     * @param string $base_url
     * @param string $login
     * @param string $password
     */
    public function __construct(string $base_url, string $login, string $password) {
        $this->base_url = $base_url;
        $this->login = $login;
        $this->password = $password;
    }

    /**
     * @param CheckSerpRankDTO $data
     * @return array
     */
    public function checkRank(CheckSerpRankDTO $data) : array
    {
        $response = Http::withBasicAuth(
            $this->login,
            $this->password
        )
        ->withOptions([
            'verify' => config('app.env') !== 'local'
        ])
        ->post(
            $this->base_url . 'serp/google/organic/live/regular',
            [
                [
                    'keyword' => $data->keyword,
                    'location_code' => $data->locationCode,
                    'language_code' => $data->languageCode,
                    'target' => '*' . $data->domain . '*'
                ]
            ]
        );

        $items = data_get($response->json(), 'tasks.0.result.0.items', []);

        if (empty($items)) {
            return [
                'found' => false,
                'rank' => null
            ];
        }

        $bestRank = min(array_column($items, 'rank_absolute'));

        return [
            'found' => true,
            'rank' => $bestRank,
            'url' => $items[0]['url'] ?? null,
            'title' => $items[0]['title'] ?? null
        ];
    }
}
