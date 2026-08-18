<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NicolasKion\SDE\ClassResolver;

class EffectModifier extends Model
{
    protected $primaryKey = 'from_stargate_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $table = 'effect_modifiers';

    protected $fillable = [
        'id',
        'effect_id',
        'domain',
        'func',
        'modified_attribute_id',
        'modifying_attribute_id',
        'operator',
        'group_id',
        'skill_type_id',
    ];

    /**
     * @return BelongsTo<Effect,$this>
     */
    public function effect(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::effect(), 'effect_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function modifiedAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'modified_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function modifyingAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'modifying_attribute_id');
    }

    /**
     * @return BelongsTo<Group,$this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::group(), 'group_id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function skillType(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'skill_type_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'effect_id' => 'integer',
            'modified_attribute_id' => 'integer',
            'modifying_attribute_id' => 'integer',
            'operator' => 'integer',
            'group_id' => 'integer',
            'skill_type_id' => 'integer',
        ];
    }
}
