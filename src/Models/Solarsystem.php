<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Solarsystem extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'constellation_id',
        'region_id',
        'security',
        'pos_x',
        'pos_y',
        'pos_z',
        'pos_2d_x',
        'pos_2d_y',
        'type',
        'has_jove_observatory',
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
     * @return HasMany<Celestial,$this>
     */
    public function celestials(): HasMany
    {
        return $this->hasMany(ClassResolver::celestial(), 'solarsystem_id');
    }

    /**
     * @return HasMany<Station,$this>
     */
    public function stations(): HasMany
    {
        return $this->hasMany(ClassResolver::station(), 'solarsystem_id');
    }

    /**
     * @return HasMany<Stargate,$this>
     */
    public function stargates(): HasMany
    {
        return $this->hasMany(ClassResolver::stargate(), 'solarsystem_id');
    }

    /**
     * @return HasMany<Faction,$this>
     */
    public function factions(): HasMany
    {
        return $this->hasMany(ClassResolver::faction(), 'solarsystem_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'constellation_id' => 'integer',
            'region_id' => 'integer',
            'security' => 'float',
            'pos_x' => 'float',
            'pos_y' => 'float',
            'pos_z' => 'float',
            'pos_2d_x' => 'float',
            'pos_2d_y' => 'float',
            'has_jove_observatory' => 'boolean',
        ];
    }
}
