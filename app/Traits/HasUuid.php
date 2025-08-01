<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasUuid
{
    /**
     * Boot function to assign UUID when creating a model.
     */
    protected static function bootHasUuid()
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Disable auto-incrementing since we're using UUIDs.
     */
    public function getIncrementing(): bool
    {
        return false;
    }

    /**
     * The key type is string for UUID.
     */
    public function getKeyType(): string
    {
        return 'string';
    }
}
