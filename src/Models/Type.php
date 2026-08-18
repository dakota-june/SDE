<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Type extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'description',
        'graphic_id',
        'group_id',
        'faction_id',
        'icon_id',
        'market_group_id',
        'meta_group_id',
        'race_id',
        'published',
        'capacity',
        'mass',
        'base_price',
        'volume',
        'packaged_volume',
        'radius',
        'portion_size',
    ];

    /**
     * @return BelongsTo<Group,$this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::group(), 'group_id');
    }

    /**
     * @return BelongsTo<Race,$this>
     */
    public function race(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::race(), 'race_id');
    }

    /**
     * @return BelongsTo<Faction,$this>
     */
    public function faction(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::faction(), 'faction_id');
    }

    /**
     * @return BelongsTo<Icon,$this>
     */
    public function icon(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::icon(), 'icon_id');
    }

    /**
     * @return BelongsTo<Graphic,$this>
     */
    public function graphic(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::graphic(), 'graphic_id');
    }

    /**
     * @return BelongsTo<MarketGroup,$this>
     */
    public function marketGroup(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::marketGroup(), 'market_group_id');
    }

    /**
     * @return BelongsTo<MetaGroup,$this>
     */
    public function metaGroup(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::metaGroup(), 'meta_group_id');
    }

    /**
     * @return HasMany<TypeAttribute,$this>
     */
    public function typeAttributes(): HasMany
    {
        return $this->hasMany(ClassResolver::typeAttribute(), 'type_id');
    }

    /**
     * @return HasMany<TypeEffect,$this>
     */
    public function typeEffects(): HasMany
    {
        return $this->hasMany(ClassResolver::typeEffect(), 'type_id');
    }

    /**
     * @return BelongsToMany<Attribute,$this>
     */
    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(
            ClassResolver::attribute(),
            'type_attributes',
            'type_id',
            'attribute_id'
        )->withPivot('value');
    }

    /**
     * @return BelongsToMany<Effect,$this>
     */
    public function effects(): BelongsToMany
    {
        return $this->belongsToMany(
            ClassResolver::effect(),
            'type_effects',
            'type_id',
            'effect_id'
        )->withPivot('is_default');
    }

    /**
     * @return HasMany<Celestial,$this>
     */
    public function celestials(): HasMany
    {
        return $this->hasMany(ClassResolver::celestial(), 'type_id');
    }

    /**
     * @return HasMany<Station,$this>
     */
    public function stations(): HasMany
    {
        return $this->hasMany(ClassResolver::station(), 'type_id');
    }

    /**
     * @return HasMany<Stargate,$this>
     */
    public function stargates(): HasMany
    {
        return $this->hasMany(ClassResolver::stargate(), 'type_id');
    }

    /**
     * @return HasMany<Bloodline,$this>
     */
    public function bloodlines(): HasMany
    {
        return $this->hasMany(ClassResolver::bloodline(), 'ship_type_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'graphic_id' => 'integer',
            'group_id' => 'integer',
            'faction_id' => 'integer',
            'icon_id' => 'integer',
            'market_group_id' => 'integer',
            'meta_group_id' => 'integer',
            'race_id' => 'integer',
            'published' => 'boolean',
            'capacity' => 'float',
            'mass' => 'float',
            'base_price' => 'float',
            'volume' => 'float',
            'packaged_volume' => 'float',
            'radius' => 'float',
            'portion_size' => 'float',
        ];
    }
}
