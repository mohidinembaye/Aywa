<?php

namespace App\Http\Controllers;

use App\Services\OrganizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Affiche le catalogue des établissements avec filtres de recherche et de catégorie.
     */
    public function index(Request $request, OrganizationService $organizationService): View
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $organizations = $organizationService->getAll($search, $category);
        $organizations->loadMissing('establishments.services.queues');
        $categories = $organizationService->getCategories();

        return view('catalog.index', [
            'organizations' => $organizations,
            'categories' => $categories,
            'currentCategory' => $category ?? 'all',
            'search' => $search,
        ]);
    }
}
