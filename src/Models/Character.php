<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use NicolasKion\SDE\ClassResolver;

class Character extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'name',
        'description',
        'race_id',
        'bloodline_id',
        'corporation_id',
        'faction_id',
        'alliance_id',
        'security_status',
        'gender',
        'birthday',
        'title',
    ];

    /**
     * @param  int[]  $ids
     */
    public static function createFromIds(array $ids): void
    {
        DB::transaction(fn () => self::query()->upsert(
            collect($ids)->map(fn ($id) => ['id' => $id])->toArray(),
            ['id']
        ), 5);
    }

    /**
     * @return BelongsTo<Race,$this>
     */
    public function race(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::race(), 'race_id');
    }

    /**
     * @return BelongsTo<Bloodline,$this>
     */
    public function bloodline(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::bloodline(), 'bloodline_id');
    }

    /**
     * @return BelongsTo<Corporation,$this>
     */
    public function corporation(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::corporation(), 'corporation_id');
    }

    /**
     * @return BelongsTo<Faction,$this>
     */
    public function faction(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::faction(), 'faction_id');
    }

    /**
     * @return BelongsTo<Alliance,$this>
     */
    public function alliance(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::alliance(), 'alliance_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'race_id' => 'integer',
            'bloodline_id' => 'integer',
            'corporation_id' => 'integer',
            'faction_id' => 'integer',
            'alliance_id' => 'integer',
            'security_status' => 'float',
            'birthday' => 'datetime',
        ];
    }
}
