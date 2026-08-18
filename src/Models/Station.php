<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NicolasKion\SDE\ClassResolver;

class Station extends Model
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
        'operation_id',
        'owner_id',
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
     * @return BelongsTo<Celestial,$this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::celestial(), 'parent_id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'type_id');
    }

    /**
     * @return BelongsTo<StationOperation,$this>
     */
    public function operation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::stationOperation(), 'operation_id');
    }

    /**
     * @return BelongsTo<Corporation,$this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::corporation(), 'owner_id');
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
            'operation_id' => 'integer',
            'owner_id' => 'integer',
        ];
    }
}
