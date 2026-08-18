<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Corporation extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'ceo_id',
        'creator_id',
        'faction_id',
        'home_station_id',
        'member_count',
        'shares',
        'date_founded',
        'description',
        'url',
        'ticker',
        'tax_rate',
        'war_eligible',
        'npc',
        'alliance_id',
    ];

    /**
     * @return BelongsTo<Character,$this>
     */
    public function ceo(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::character(), 'ceo_id');
    }

    /**
     * @return BelongsTo<Character,$this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::character(), 'creator_id');
    }

    /**
     * @return BelongsTo<Faction,$this>
     */
    public function faction(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::faction(), 'faction_id');
    }

    /**
     * @return BelongsTo<Station,$this>
     */
    public function homeStation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::station(), 'home_station_id');
    }

    /**
     * @return BelongsTo<Alliance,$this>
     */
    public function alliance(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::alliance(), 'alliance_id');
    }

    /**
     * @return HasMany<Character,$this>
     */
    public function characters(): HasMany
    {
        return $this->hasMany(ClassResolver::character(), 'corporation_id');
    }

    /**
     * @return HasMany<Bloodline,$this>
     */
    public function bloodlines(): HasMany
    {
        return $this->hasMany(ClassResolver::bloodline(), 'corporation_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'ceo_id' => 'integer',
            'creator_id' => 'integer',
            'faction_id' => 'integer',
            'home_station_id' => 'integer',
            'alliance_id' => 'integer',
            'member_count' => 'integer',
            'shares' => 'integer',
            'tax_rate' => 'float',
            'date_founded' => 'datetime',
            'war_eligible' => 'boolean',
            'npc' => 'boolean',
        ];
    }
}
