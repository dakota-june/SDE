<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Group extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'category_id',
        'icon_id',
        'published',
        'use_base_price',
        'anchored',
        'anchorable',
        'fittable_non_singleton',
    ];

    /**
     * @return BelongsTo<Icon,$this>
     */
    public function icon(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::icon(), 'icon_id');
    }

    /**
     * @return BelongsTo<Category,$this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::category(), 'category_id');
    }

    /**
     * @return HasMany<Type,$this>
     */
    public function types(): HasMany
    {
        return $this->hasMany(ClassResolver::type(), 'group_id');
    }

    /**
     * @return HasMany<Celestial,$this>
     */
    public function celestials(): HasMany
    {
        return $this->hasMany(ClassResolver::celestial(), 'group_id');
    }

    /**
     * @return HasMany<EffectModifier,$this>
     */
    public function effectModifiers(): HasMany
    {
        return $this->hasMany(ClassResolver::effectModifier(), 'group_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'category_id' => 'integer',
            'icon_id' => 'integer',
            'published' => 'boolean',
            'use_base_price' => 'boolean',
            'anchored' => 'boolean',
            'anchorable' => 'boolean',
            'fittable_non_singleton' => 'boolean',
        ];
    }
}
