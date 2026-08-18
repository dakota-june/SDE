<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Service extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
    ];

    /**
     * @return BelongsToMany<StationOperation,$this>
     */
    public function operations(): BelongsToMany
    {
        return $this->belongsToMany(
            ClassResolver::stationOperation(),
            'operation_services',
            'service_id',
            'station_operation_id'
        );
    }

    /**
     * @return HasMany<OperationService,$this>
     */
    public function operationServices(): HasMany
    {
        return $this->hasMany(ClassResolver::operationService(), 'service_id');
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
