<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Bloodline extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'description',
        'race_id',
        'ship_type_id',
        'corporation_id',
        'willpower',
        'perception',
        'charisma',
        'intelligence',
        'memory',
    ];

    /**
     * @return BelongsTo<Race,$this>
     */
    public function race(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::race(), 'race_id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function shipType(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'ship_type_id');
    }

    /**
     * @return BelongsTo<Corporation,$this>
     */
    public function corporation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::corporation(), 'corporation_id');
    }

    /**
     * @return HasMany<Character,$this>
     */
    public function characters(): HasMany
    {
        return $this->hasMany(ClassResolver::character(), 'bloodline_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'race_id' => 'integer',
            'ship_type_id' => 'integer',
            'corporation_id' => 'integer',
            'willpower' => 'integer',
            'perception' => 'integer',
            'charisma' => 'integer',
            'intelligence' => 'integer',
            'memory' => 'integer',
        ];
    }
}
