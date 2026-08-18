<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NicolasKion\SDE\ClassResolver;

class Effect extends Model
{
    protected $table = 'effects';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'description',
        'disallow_auto_repeat',
        'discharge_attribute_id',
        'display_name',
        'duration_attribute_id',
        'effect_category',
        'electronic_chance',
        'falloff_attribute_id',
        'icon_id',
        'is_assistance',
        'is_offensive',
        'is_warp_safe',
        'name',
        'post_expression',
        'pre_expression',
        'published',
        'range_attribute_id',
        'range_chance',
        'tracking_speed_attribute_id',
        'propulsion_chance',
        'resistance_attribute_id',
        'fitting_usage_chance_attribute_id',
    ];

    /**
     * @return HasMany<EffectModifier,$this>
     */
    public function effectModifiers(): HasMany
    {
        return $this->hasMany(ClassResolver::effectModifier(), 'effect_id');
    }

    /**
     * @return HasMany<TypeEffect,$this>
     */
    public function typeEffects(): HasMany
    {
        return $this->hasMany(ClassResolver::typeEffect(), 'effect_id');
    }

    /**
     * @return BelongsTo<Icon,$this>
     */
    public function icon(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::icon(), 'icon_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function dischargeAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'discharge_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function durationAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'duration_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function falloffAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'falloff_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function rangeAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'range_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function trackingSpeedAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'tracking_speed_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function resistanceAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'resistance_attribute_id');
    }

    /**
     * @return BelongsTo<Attribute,$this>
     */
    public function fittingUsageChanceAttribute(): BelongsTo
    {
        return $this->belongsTo(ClassResolver::attribute(), 'fitting_usage_chance_attribute_id');
    }

    /**
     * @return array<string,string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'icon_id' => 'integer',
            'effect_category' => 'integer',
            'post_expression' => 'integer',
            'pre_expression' => 'integer',
            'discharge_attribute_id' => 'integer',
            'duration_attribute_id' => 'integer',
            'falloff_attribute_id' => 'integer',
            'range_attribute_id' => 'integer',
            'tracking_speed_attribute_id' => 'integer',
            'resistance_attribute_id' => 'integer',
            'fitting_usage_chance_attribute_id' => 'integer',
            'disallow_auto_repeat' => 'boolean',
            'electronic_chance' => 'boolean',
            'is_assistance' => 'boolean',
            'is_offensive' => 'boolean',
            'is_warp_safe' => 'boolean',
            'published' => 'boolean',
            'range_chance' => 'boolean',
            'propulsion_chance' => 'boolean',
        ];
    }
}
