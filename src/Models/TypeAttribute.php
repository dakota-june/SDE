<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NicolasKion\SDE\ClassResolver;

class TypeAttribute extends Model
{
    protected $fillable = [
        'type_id',
        'attribute_id',
        'value',
    ];

    /**
     * @return BelongsTo<Type,$this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'type_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'attribute_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'type_id' => 'integer',
            'attribute_id' => 'integer',
            'value' => 'float',
        ];
    }
}
