<?php

namespace App\Http\Controllers;

use App\Contracts\Services\DataForSeoDataServiceContract;
use App\Contracts\Services\DataForSeoServiceContract;
use App\Http\Requests\CheckSerpRankRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Spatie\DataTransferObject\Exceptions\UnknownProperties;

class SerpController extends Controller
{
    /**
     * @param DataForSeoDataServiceContract $dataService
     * @return View
     */
    public function index(DataForSeoDataServiceContract $dataService): View
    {
        $languages = $dataService->getLanguages();

        return view('serp.index', compact('languages'));
    }

    /**
     * @param CheckSerpRankRequest $request
     * @param DataForSeoServiceContract $service
     * @return JsonResponse
     * @throws UnknownProperties
     */
    public function check(CheckSerpRankRequest $request, DataForSeoServiceContract $service): JsonResponse
    {
        return response()->json(
            $service->checkRank($request->toDTO())
        );
    }
}
