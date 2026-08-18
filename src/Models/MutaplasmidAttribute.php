<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NicolasKion\SDE\ClassResolver;

class MutaplasmidAttribute extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'mutaplasmid_id',
        'attribute_id',
        'min',
        'max',
        'high_is_good',
    ];

    /**
     * @return BelongsTo<Mutaplasmid,$this>
     */
    public function mutaplasmid(): BelongsTo
    {
        return $this->belongsTo(Mutaplasmid::class, 'mutaplasmid_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'attribute_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'mutaplasmid_id' => 'integer',
            'attribute_id' => 'integer',
            'min' => 'float',
            'max' => 'float',
            'high_is_good' => 'boolean',
        ];
    }
}
