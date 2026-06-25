<?php

namespace App\Relationships;

use App\Models\SchemaMarkup;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait SchemaRelationship
{
    public function schema(): MorphMany
    {
        return $this->morphMany(SchemaMarkup::class, 'schemamarkup');
    }
}
