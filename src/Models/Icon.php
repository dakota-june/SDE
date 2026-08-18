<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Icon extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'file',
        'description',
    ];

    /**
     * @return HasMany<Type,$this>
     */
    public function types(): HasMany
    {
        return $this->hasMany(ClassResolver::type(), 'icon_id');
    }

    /**
     * @return HasMany<Attribute,$this>
     */
    public function attributes(): HasMany
    {
        return $this->hasMany(ClassResolver::attribute(), 'icon_id');
    }

    /**
     * @return HasMany<MarketGroup,$this>
     */
    public function marketGroups(): HasMany
    {
        return $this->hasMany(ClassResolver::marketGroup(), 'icon_id');
    }

    /**
     * @return HasMany<MetaGroup,$this>
     */
    public function metaGroups(): HasMany
    {
        return $this->hasMany(ClassResolver::metaGroup(), 'icon_id');
    }

    /**
     * @return HasMany<Category,$this>
     */
    public function categories(): HasMany
    {
        return $this->hasMany(ClassResolver::category(), 'icon_id');
    }

    /**
     * @return HasMany<Group,$this>
     */
    public function groups(): HasMany
    {
        return $this->hasMany(ClassResolver::group(), 'icon_id');
    }

    /**
     * @return HasMany<Effect,$this>
     */
    public function effects(): HasMany
    {
        return $this->hasMany(ClassResolver::effect(), 'icon_id');
    }

    /**
     * @return HasMany<Race,$this>
     */
    public function races(): HasMany
    {
        return $this->hasMany(ClassResolver::race(), 'icon_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }
}
