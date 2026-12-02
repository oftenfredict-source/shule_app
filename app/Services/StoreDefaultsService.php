<?php

namespace App\Services;

use App\Models\StoreMeasurementType;
use App\Models\StoreUnitOfMeasure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StoreDefaultsService
{
    /**
     * Default measurement types are no longer created.
     * Opening the store removes unused system defaults that were seeded earlier.
     */
    public static function seedForSchool(int $schoolID): void
    {
        self::removeUnusedSystemDefaults($schoolID);
    }

    public static function removeUnusedSystemDefaults(int $schoolID): void
    {
        $typeIds = StoreMeasurementType::where('schoolID', $schoolID)
            ->where('is_system', true)
            ->pluck('measurement_typeID');

        if ($typeIds->isEmpty()) {
            return;
        }

        $unitIds = StoreUnitOfMeasure::whereIn('measurement_typeID', $typeIds)->pluck('unitID');
        $usedUnitIds = self::referencedIds($unitIds, [
            ['store_items', 'unitID'],
            ['store_item_units', 'unitID'],
            ['store_item_package_specs', 'unitID'],
            ['store_stock_units', 'unitID'],
            ['store_item_incidents', 'unitID'],
            ['store_requisition_items', 'unitID'],
        ]);
        $usedTypeIds = self::referencedIds($typeIds, [
            ['store_items', 'measurement_typeID'],
        ]);

        $deletableUnitIds = $unitIds->diff($usedUnitIds)->values();
        if ($deletableUnitIds->isNotEmpty()) {
            StoreUnitOfMeasure::whereIn('unitID', $deletableUnitIds)->delete();
        }

        $typesStillHavingUnits = StoreUnitOfMeasure::whereIn('measurement_typeID', $typeIds)
            ->pluck('measurement_typeID');

        $deletableTypeIds = $typeIds->diff($usedTypeIds)->diff($typesStillHavingUnits)->values();
        if ($deletableTypeIds->isNotEmpty()) {
            StoreMeasurementType::whereIn('measurement_typeID', $deletableTypeIds)->delete();
        }
    }

    /**
     * @param  Collection<int, int|string>  $ids
     * @param  array<int, array{0: string, 1: string}>  $tables
     * @return Collection<int, int|string>
     */
    private static function referencedIds(Collection $ids, array $tables): Collection
    {
        if ($ids->isEmpty()) {
            return collect();
        }

        $used = collect();
        foreach ($tables as [$table, $column]) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                continue;
            }
            $used = $used->merge(
                DB::table($table)->whereIn($column, $ids)->pluck($column)
            );
        }

        return $used->unique()->values();
    }
}
