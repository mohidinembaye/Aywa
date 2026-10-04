<?php

namespace App\Support;

/**
 * MenuRegistry - Point d'extension centralisé pour la navigation modulaire.
 *
 * Permet aux différents modules métier d'enregistrer dynamiquement leurs
 * entrées de navigation (pour les espaces usager, hôte, agent, admin)
 * sans modifier les vues ou routes partagées du socle.
 */
class MenuRegistry
{
    /**
     * Entrées de menus regroupées par section ('host', 'agent', 'admin', 'public').
     *
     * @var array<string, array<string, array>>
     */
    protected array $items = [];

    /**
     * Enregistre un élément de menu dans une section donnée.
     *
     * @param string $section Section cible ('host', 'agent', 'admin', 'public', etc.)
     * @param array $item Définition de l'élément (key, label, url/route, icon, order, permission, etc.)
     */
    public function register(string $section, array $item): void
    {
        $key = $item['key'] ?? (string) ($item['route'] ?? $item['url'] ?? uniqid('menu_', true));
        $item['key'] = $key;
        $item['order'] = $item['order'] ?? 50;

        $this->items[$section][$key] = $item;
    }

    /**
     * Récupère tous les éléments d'une section, triés par 'order' croissant.
     *
     * @param string $section
     * @return array
     */
    public function get(string $section): array
    {
        $sectionItems = array_values($this->items[$section] ?? []);

        foreach ($sectionItems as &$item) {
            if (empty($item['url']) && !empty($item['route'])) {
                try {
                    $item['url'] = \Illuminate\Support\Facades\Route::has($item['route'])
                        ? route($item['route'])
                        : $item['route'];
                } catch (\Throwable) {
                    $item['url'] = '#';
                }
            }
        }
        unset($item);

        usort($sectionItems, static function (array $a, array $b): int {
            return ($a['order'] ?? 50) <=> ($b['order'] ?? 50);
        });

        return $sectionItems;
    }

    /**
     * Récupère toutes les sections enregistrées.
     *
     * @return array<string, array>
     */
    public function all(): array
    {
        $result = [];
        foreach (array_keys($this->items) as $section) {
            $result[$section] = $this->get($section);
        }

        return $result;
    }

    /**
     * Vérifie si un élément spécifique existe dans une section.
     *
     * @param string $section
     * @param string $key
     * @return bool
     */
    public function has(string $section, string $key): bool
    {
        return isset($this->items[$section][$key]);
    }

    /**
     * Réinitialise les éléments enregistrés (principalement utilisé pour les tests).
     */
    public function clear(): void
    {
        $this->items = [];
    }
}
