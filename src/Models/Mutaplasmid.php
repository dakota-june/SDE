<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Mutaplasmid extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'output_type_id',
    ];

    /**
     * @return BelongsTo<Type,$this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function outputType(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'output_type_id');
    }

    /**
     * @return HasMany<MutaplasmidAttribute,$this>
     */
    public function attributes(): HasMany
    {
        return $this->hasMany(MutaplasmidAttribute::class, 'mutaplasmid_id');
    }

    /**
     * @return HasMany<MutaplasmidApplicableType,$this>
     */
    public function applicableTypes(): HasMany
    {
        return $this->hasMany(MutaplasmidApplicableType::class, 'mutaplasmid_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'output_type_id' => 'integer',
        ];
    }
}
