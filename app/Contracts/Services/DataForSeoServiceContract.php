<?php

namespace App\Contracts\Services;

use App\DataTransferObjects\CheckSerpRankDTO;

interface DataForSeoServiceContract
{
    /**
     * @param CheckSerpRankDTO $data
     * @return array
     */
    public function checkRank(
        CheckSerpRankDTO $data
    ): array;
}
