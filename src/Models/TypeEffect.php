<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NicolasKion\SDE\ClassResolver;

class TypeEffect extends Model
{
    protected $table = 'type_effects';

    protected $fillable = [
        'id',
        'type_id',
        'effect_id',
        'is_default',
    ];

    /**
     * @return BelongsTo<Type,$this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'type_id');
    }

    /**
     * @return BelongsTo<Effect,$this>
     */
    public function effect(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::effect(), 'effect_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'type_id' => 'integer',
            'effect_id' => 'integer',
            'is_default' => 'boolean',
        ];
    }
}
