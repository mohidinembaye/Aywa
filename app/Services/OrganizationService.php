<?php

namespace App\Services;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * Service gérant le catalogue et la recherche d'organisations.
 * Partagé entre le contrôleur Web et l'API v1.
 */
class OrganizationService
{
    /**
     * Récupère la liste des organisations avec filtres de recherche et catégorie.
     */
    public function getAll(?string $search = null, ?string $category = null, bool $onlyActive = true): Collection
    {
        if (! Schema::hasTable('organizations')) {
            return new Collection;
        }

        $query = Organization::query();

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        if (! empty($category) && $category !== 'all') {
            $query->where('category', $category);
        }

        if (! empty($search)) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category_label', 'like', "%{$search}%")
                    ->orWhereHas('establishments', function ($eq) use ($search) {
                        $eq->where('name', 'like', "%{$search}%")
                            ->orWhere('city', 'like', "%{$search}%")
                            ->orWhereHas('services', function ($sq) use ($search) {
                                $sq->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Recherche une organisation par son ID (UUID).
     */
    public function findById(string $id): ?Organization
    {
        if (! Schema::hasTable('organizations')) {
            return null;
        }

        return Organization::find($id);
    }

    /**
     * Recherche une organisation par son slug.
     */
    public function findBySlug(string $slug): ?Organization
    {
        if (! Schema::hasTable('organizations')) {
            return null;
        }

        return Organization::where('slug', $slug)->first();
    }

    /**
     * Récupère la liste distincte des catégories avec leur libellé et le décompte d'organisations actives.
     */
    public function getCategories(): array
    {
        if (! Schema::hasTable('organizations')) {
            return [['id' => 'all', 'label' => 'Tous les secteurs', 'count' => 0]];
        }

        $categories = Organization::where('is_active', true)
            ->select('category', 'category_label')
            ->distinct()
            ->get();

        $result = [
            ['id' => 'all', 'label' => 'Tous les secteurs', 'count' => Organization::where('is_active', true)->count()],
        ];

        foreach ($categories as $cat) {
            $count = Organization::where('is_active', true)->where('category', $cat->category)->count();
            $result[] = [
                'id' => $cat->category,
                'label' => $cat->category_label ?? ucfirst($cat->category),
                'count' => $count,
            ];
        }

        return $result;
    }
}
