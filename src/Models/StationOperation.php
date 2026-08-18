<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class StationOperation extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
    ];

    /**
     * @return BelongsToMany<Service,$this>
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            ClassResolver::service(),
            'operation_services',
            'station_operation_id',
            'service_id'
        );
    }

    /**
     * @return HasMany<OperationService,$this>
     */
    public function operationServices(): HasMany
    {
        return $this->hasMany(ClassResolver::operationService(), 'station_operation_id');
    }

    /**
     * @return HasMany<Station,$this>
     */
    public function stations(): HasMany
    {
        return $this->hasMany(ClassResolver::station(), 'operation_id');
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
