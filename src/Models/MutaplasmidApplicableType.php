<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NicolasKion\SDE\ClassResolver;

class MutaplasmidApplicableType extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'mutaplasmid_id',
        'input_type_id',
    ];

    /**
     * @return BelongsTo<Mutaplasmid,$this>
     */
    public function mutaplasmid(): BelongsTo
    {
        return $this->belongsTo(Mutaplasmid::class, 'mutaplasmid_id');
    }

    /**
     * @return BelongsTo<Type,$this>
     */
    public function inputType(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::type(), 'input_type_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'mutaplasmid_id' => 'integer',
            'input_type_id' => 'integer',
        ];
    }
}
