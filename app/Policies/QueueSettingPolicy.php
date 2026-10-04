<?php

namespace App\Policies;

use App\Models\Establishment;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\User;

class QueueSettingPolicy
{
    /**
     * L'administrateur a un accès complet aux réglages des files.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Détermine si l'utilisateur peut consulter les paramètres d'une file.
     */
    public function view(User $user, QueueSetting $setting): bool
    {
        $settingOrgId = $this->resolveSettingOrganizationId($setting);

        return ! empty($user->organization_id) && $user->organization_id === $settingOrgId;
    }

    /**
     * Détermine si l'utilisateur peut modifier les paramètres d'une file (seuils, délais).
     * Réservé aux Agents de l'organisation concernée. Les Hôtes ne peuvent pas modifier les paramètres.
     */
    public function update(User $user, QueueSetting $setting): bool
    {
        if (! $user->isAgent()) {
            return false;
        }

        $settingOrgId = $this->resolveSettingOrganizationId($setting);

        return ! empty($user->organization_id) && $user->organization_id === $settingOrgId;
    }

    /**
     * Résout l'organisation de rattachement des paramètres via la relation du modèle.
     */
    protected function resolveSettingOrganizationId(QueueSetting $setting): ?string
    {
        $setting->loadMissing('queue.service.establishment');

        /** @var Queue|null $queue */
        $queue = $setting->queue;
        /** @var Service|null $service */
        $service = $queue?->service;
        /** @var Establishment|null $establishment */
        $establishment = $service?->establishment;

        return $establishment?->organization_id;
    }
}
