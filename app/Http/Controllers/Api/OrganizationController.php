<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    /**
     * Liste des organisations (API v1).
     */
    public function index(Request $request, OrganizationService $organizationService): JsonResponse
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $organizations = $organizationService->getAll($search, $category);

        return response()->json([
            'status' => 'success',
            'count' => $organizations->count(),
            'data' => $organizations,
        ]);
    }

    /**
     * Détail d'une organisation par son ID ou slug (API v1).
     */
    public function show(string $idOrSlug, OrganizationService $organizationService): JsonResponse
    {
        $organization = is_numeric($idOrSlug)
            ? $organizationService->findById((int) $idOrSlug)
            : $organizationService->findBySlug($idOrSlug);

        if (!$organization) {
            return response()->json([
                'status' => 'error',
                'message' => 'Établissement non trouvé.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $organization,
        ]);
    }
}
