<?php

namespace App\Http\Controllers;

use App\Services\OrganizationService;
use App\Support\MenuRegistry;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected OrganizationService $organizationService,
        protected MenuRegistry $menuRegistry
    ) {}

    /**
     * Affiche la page d'accueil d'AYWA (Landing page).
     */
    public function index(): View
    {
        $organizations = $this->organizationService->getAll();
        $categories = $this->organizationService->getCategories();
        $menus = $this->menuRegistry->all();

        return view('home', [
            'organizations' => $organizations,
            'categories' => $categories,
            'menus' => $menus,
        ]);
    }
}
