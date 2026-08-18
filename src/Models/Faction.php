<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Faction extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'description',
        'corporation_id',
        'militia_corporation_id',
        'solarsystem_id',
        'size_factor',
        'station_count',
        'station_system_count',
        'is_unique',
    ];

    /**
     * @return BelongsTo<Corporation,$this>
     */
    public function corporation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::corporation(), 'corporation_id');
    }

    /**
     * @return BelongsTo<Corporation,$this>
     */
    public function militiaCorporation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::corporation(), 'militia_corporation_id');
    }

    /**
     * @return BelongsTo<Solarsystem,$this>
     */
    public function solarSystem(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::solarsystem(), 'solarsystem_id');
    }

    /**
     * @return HasMany<Corporation,$this>
     */
    public function corporations(): HasMany
    {
        return $this->hasMany(ClassResolver::corporation(), 'faction_id');
    }

    /**
     * @return HasMany<Character,$this>
     */
    public function characters(): HasMany
    {
        return $this->hasMany(ClassResolver::character(), 'faction_id');
    }

    /**
     * @return HasMany<Alliance,$this>
     */
    public function alliances(): HasMany
    {
        return $this->hasMany(ClassResolver::alliance(), 'faction_id');
    }

    /**
     * @return HasMany<Type,$this>
     */
    public function types(): HasMany
    {
        return $this->hasMany(ClassResolver::type(), 'faction_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'corporation_id' => 'integer',
            'militia_corporation_id' => 'integer',
            'solarsystem_id' => 'integer',
            'size_factor' => 'float',
            'station_count' => 'integer',
            'station_system_count' => 'integer',
            'is_unique' => 'boolean',
        ];
    }
}
