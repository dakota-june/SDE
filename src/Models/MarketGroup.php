<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class MarketGroup extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'description',
        'has_types',
        'icon_id',
        'parent_id',
    ];

    /**
     * @return HasMany<Type,$this>
     */
    public function types(): HasMany
    {
        return $this->hasMany(ClassResolver::type(), 'market_group_id');
    }

    /**
     * @return BelongsTo<Icon,$this>
     */
    public function icon(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::icon(), 'icon_id');
    }

    /**
     * @return BelongsTo<MarketGroup,$this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::marketGroup(), 'parent_id');
    }

    /**
     * @return HasMany<MarketGroup,$this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(ClassResolver::marketGroup(), 'parent_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'icon_id' => 'integer',
            'parent_id' => 'integer',
            'has_types' => 'boolean',
        ];
    }
}
