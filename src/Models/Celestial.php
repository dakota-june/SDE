<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Celestial extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'solarsystem_id',
        'constellation_id',
        'region_id',
        'parent_id',
        'type_id',
        'group_id',
    ];

    /**
     * @return BelongsTo<Region,$this>
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::region(), 'region_id');
    }

    /**
     * @return BelongsTo<Constellation,$this>
     */
    public function constellation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::constellation(), 'constellation_id');
    }

    /**
     * @return BelongsTo<Solarsystem,$this>
     */
    public function solarSystem(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::solarsystem(), 'solarsystem_id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'type_id');
    }

    /**
     * @return BelongsTo<Group,$this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::group(), 'group_id');
    }

    /**
     * @return BelongsTo<Celestial,$this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::celestial(), 'parent_id');
    }

    /**
     * @return HasMany<Celestial,$this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(ClassResolver::celestial(), 'parent_id');
    }

    /**
     * @return HasMany<Station,$this>
     */
    public function stations(): HasMany
    {
        return $this->hasMany(ClassResolver::station(), 'parent_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'solarsystem_id' => 'integer',
            'constellation_id' => 'integer',
            'region_id' => 'integer',
            'parent_id' => 'integer',
            'type_id' => 'integer',
            'group_id' => 'integer',
        ];
    }
}
