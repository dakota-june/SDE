<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Alliance extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'ticker',
        'creator_id',
        'creator_corporation_id',
        'faction_id',
        'date_founded',
    ];

    /**
     * @return BelongsTo<Character,$this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::character(), 'creator_id');
    }

    /**
     * @return BelongsTo<Corporation,$this>
     */
    public function creatorCorporation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::corporation(), 'creator_corporation_id');
    }

    /**
     * @return BelongsTo<Faction,$this>
     */
    public function faction(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::faction(), 'faction_id');
    }

    /**
     * @return HasMany<Corporation,$this>
     */
    public function corporations(): HasMany
    {
        return $this->hasMany(ClassResolver::corporation(), 'alliance_id');
    }

    /**
     * @return HasMany<Character,$this>
     */
    public function characters(): HasMany
    {
        return $this->hasMany(ClassResolver::character(), 'alliance_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'creator_id' => 'integer',
            'creator_corporation_id' => 'integer',
            'faction_id' => 'integer',
            'date_founded' => 'datetime',
        ];
    }
}
