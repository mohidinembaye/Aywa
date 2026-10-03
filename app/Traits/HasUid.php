<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * Trait HasUid
 *
 * Combine le trait natif HasUuids de Laravel avec un accesseur d'alias pour la propriété `uid`.
 * Garantit que $model->id et $model->uid pointent vers le même identifiant UUID immuable.
 */
trait HasUid
{
    use HasUuids;

    /**
     * Accesseur d'alias pour uid (spécification du cahier des charges).
     */
    public function getUidAttribute(): string
    {
        return (string) $this->id;
    }

    /**
     * Scope pour rechercher indifféremment par UUID.
     */
    public function scopeWhereUid($query, string $uid)
    {
        return $query->where($this->getTable() . '.id', $uid);
    }
}
