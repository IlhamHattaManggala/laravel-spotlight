<?php

declare(strict_types=1);

namespace Manggala\Spotlight\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Manggala\Spotlight\Facades\Spotlight;

final class SpotlightController extends Controller
{
    public function query(Request $request): JsonResponse
    {
        $term = (string) $request->input('query', '');
        $user = $request->user();

        $modelResults = Spotlight::searchModels($term, $user);

        return response()->json([
            'query' => $term,
            'results' => $modelResults->values()->toArray(),
        ]);
    }

    public function execute(Request $request, string $id): JsonResponse
    {
        $result = Spotlight::executeCommand($id);

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }
}
