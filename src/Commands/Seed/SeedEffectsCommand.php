<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Commands\Seed;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use NicolasKion\SDE\ClassResolver;
use NicolasKion\SDE\Data\Dto\EffectDto;
use NicolasKion\SDE\Models\Effect;
use NicolasKion\SDE\Models\EffectModifier;
use NicolasKion\SDE\Support\JSONL;

use function array_chunk;
use function array_column;
use function count;

use function Laravel\Prompts\spin;

class SeedEffectsCommand extends BaseSeedCommand
{
    protected const string DOGMA_EFFECTS_FILE = 'sde/dogmaEffects.jsonl';

    /**
     * Modifiers are written with a plain insert rather than an upsert, so the
     * placeholder budget is spent on ten columns per row.
     */
    protected const int MODIFIER_INSERT_CHUNK_SIZE = 500;

    /**
     * @var list<string>
     */
    protected const array EFFECT_UPDATE_COLUMNS = [
        'name',
        'description',
        'icon_id',
        'published',
        'is_assistance',
        'is_offensive',
        'is_warp_safe',
        'discharge_attribute_id',
        'duration_attribute_id',
        'falloff_attribute_id',
        'range_attribute_id',
        'tracking_speed_attribute_id',
        'propulsion_chance',
        'electronic_chance',
        'effect_category',
        'disallow_auto_repeat',
        'display_name',
        'range_chance',
        'fitting_usage_chance_attribute_id',
        'resistance_attribute_id',
        'updated_at',
    ];

    protected $signature = 'sde:seed:effects';

    /**
     * @throws Exception
     */
    public function handle(): int
    {
        $this->ensureSDEExists();
        $this->startMemoryTracking();

        $count = spin(fn () => $this->processEffects(), 'Seeding Effects and Modifiers');

        $this->displayMemoryStats($count);

        return self::SUCCESS;
    }

    /**
     * Process effects and their modifiers from JSONL file
     */
    private function processEffects(): int
    {
        $effectModel = ClassResolver::effect();
        $effectModifierModel = ClassResolver::effectModifier();

        $effectsBuffer = [];
        $modifiersBuffer = [];
        $count = 0;

        // Process effects and their modifiers together in one pass
        foreach (JSONL::lazy(Storage::path(self::DOGMA_EFFECTS_FILE), EffectDto::class) as $effect) {
            $effectsBuffer[] = [
                'id' => $effect->id,
                'name' => $effect->name,
                'description' => $effect->description,
                'icon_id' => $effect->iconId,
                'published' => $effect->published,
                'is_assistance' => $effect->isAssistance,
                'is_offensive' => $effect->isOffensive,
                'is_warp_safe' => $effect->isWarpSafe,
                'discharge_attribute_id' => $effect->dischargeAttributeId,
                'duration_attribute_id' => $effect->durationAttributeId,
                'falloff_attribute_id' => $effect->falloffAttributeId,
                'range_attribute_id' => $effect->rangeAttributeId,
                'tracking_speed_attribute_id' => $effect->trackingSpeedAttributeId,
                'propulsion_chance' => $effect->propulsionChance,
                'electronic_chance' => $effect->electronicChance,
                'effect_category' => $effect->effectCategoryId,
                'disallow_auto_repeat' => $effect->disallowAutoRepeat,
                'display_name' => $effect->displayName,
                'range_chance' => $effect->rangeChance,
                'fitting_usage_chance_attribute_id' => $effect->fittingUsageChanceAttributeId,
                'resistance_attribute_id' => $effect->resistanceAttributeId,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Collect modifiers for this effect
            foreach ($effect->modifierInfo as $modifier) {
                $modifiersBuffer[] = [
                    'effect_id' => $effect->id,
                    'domain' => $modifier->domain,
                    'func' => $modifier->func,
                    'modified_attribute_id' => $modifier->modifiedAttributeId,
                    'modifying_attribute_id' => $modifier->modifyingAttributeId,
                    'operator' => $modifier->operation,
                    'group_id' => $modifier->groupId,
                    'skill_type_id' => $modifier->skillTypeId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $count++;

            // Flush buffers when chunk size is reached
            if (count($effectsBuffer) >= self::UPSERT_CHUNK_SIZE) {
                $this->flush($effectModel, $effectModifierModel, $effectsBuffer, $modifiersBuffer);

                $effectsBuffer = [];
                $modifiersBuffer = [];
            }
        }

        // Flush remaining effects and modifiers
        $this->flush($effectModel, $effectModifierModel, $effectsBuffer, $modifiersBuffer);

        return $count;
    }

    /**
     * Write one batch of effects and their modifiers.
     *
     * Effects have a natural primary key and are upserted. Modifiers do not:
     * rows for the same effect can differ only by `group_id` or
     * `skill_type_id`, and both are nullable, so no unique index over them
     * would match reliably on SQLite or Postgres, where NULL never equals
     * NULL. Instead the modifier set is replaced wholesale for the effects in
     * this batch, which is idempotent and needs no unique constraint.
     *
     * @param  class-string<Effect>  $effectModel
     * @param  class-string<EffectModifier>  $effectModifierModel
     * @param  list<array<string, mixed>>  $effectsBuffer
     * @param  list<array<string, mixed>>  $modifiersBuffer
     */
    private function flush(string $effectModel, string $effectModifierModel, array $effectsBuffer, array $modifiersBuffer): void
    {
        if ($effectsBuffer === []) {
            return;
        }

        DB::transaction(function () use ($effectModel, $effectModifierModel, $effectsBuffer, $modifiersBuffer): void {
            $effectModel::query()->upsert($effectsBuffer, ['id'], self::EFFECT_UPDATE_COLUMNS);

            // Clear by the effects in this batch, not by the effects that
            // happen to have modifiers, so an effect that lost all of its
            // modifiers in a newer build does not keep stale rows.
            $effectModifierModel::query()
                ->whereIn('effect_id', array_column($effectsBuffer, 'id'))
                ->delete();

            foreach (array_chunk($modifiersBuffer, self::MODIFIER_INSERT_CHUNK_SIZE) as $chunk) {
                $effectModifierModel::query()->insert($chunk);
            }
        });
    }
}
