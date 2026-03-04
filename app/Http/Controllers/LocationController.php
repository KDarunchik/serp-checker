<?php

namespace App\Http\Controllers;

use App\Contracts\Services\DataForSeoDataServiceContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{

    /**
     * @param Request $request
     * @param DataForSeoDataServiceContract $service
     * @return mixed
     */
    public function search(Request $request, DataForSeoDataServiceContract $service) : JsonResponse{

        $query = $request->string('q')->toString();

        return response()->json(
            $service->searchLocations($query)
        );
    }
}
