<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use NicolasKion\SDE\ClassResolver;

class Stargate extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'solarsystem_id',
        'constellation_id',
        'region_id',
        'destination_id',
        'type_id',
        'position_x',
        'position_y',
        'position_z',
    ];

    /**
     * @return BelongsTo<Solarsystem,$this>
     */
    public function solarsystem(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::solarsystem(), 'solarsystem_id');
    }

    /**
     * @return BelongsTo<Constellation,$this>
     */
    public function constellation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::constellation(), 'constellation_id');
    }

    /**
     * @return BelongsTo<Region,$this>
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::region(), 'region_id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'type_id');
    }

    /**
     * @return BelongsTo<Stargate,$this>
     */
    public function destination(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::stargate(), 'destination_id');
    }

    /**
     * @return HasOne<SolarsystemConnection,$this>
     */
    public function connection(): HasOne
    {
        return $this->hasOne(ClassResolver::solarsystemConnection(), 'from_stargate_id');
    }

    /**
     * @return HasMany<SolarsystemConnection,$this>
     */
    public function incomingConnections(): HasMany
    {
        return $this->hasMany(ClassResolver::solarsystemConnection(), 'to_stargate_id');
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
            'destination_id' => 'integer',
            'type_id' => 'integer',
            'position_x' => 'integer',
            'position_y' => 'integer',
            'position_z' => 'integer',
        ];
    }
}
