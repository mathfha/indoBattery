<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUuidRouteKey
{
    public static function bootHasUuidRouteKey(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });

        static::saving(function (self $model): void {
            if ($model->exists && $model->isDirty('uuid') && filled($model->getOriginal('uuid'))) {
                $model->uuid = (string) $model->getOriginal('uuid');
            }

            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function resolveRouteBinding($value, $field = null): ?static
    {
        $column = $field ?? $this->getRouteKeyName();
        if ($column === 'uuid' && ! Str::isUuid((string) $value)) {
            return null;
        }

        return parent::resolveRouteBinding($value, $field);
    }

    public function resolveSoftDeletableRouteBinding($value, $field = null): ?static
    {
        $column = $field ?? $this->getRouteKeyName();
        if ($column === 'uuid' && ! Str::isUuid((string) $value)) {
            return null;
        }

        return parent::resolveSoftDeletableRouteBinding($value, $field);
    }
}
