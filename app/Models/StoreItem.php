<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreItem extends Model
{
    protected $table = 'store_items';
    protected $primaryKey = 'itemID';

    protected $fillable = [
        'schoolID',
        'item_name',
        'categoryID',
        'measurement_typeID',
        'unitID',
        'receiving_unitID',
        'has_packages',
        'issue_mode',
        'status',
    ];

    protected $casts = [
        'has_packages' => 'boolean',
    ];

    /**
     * Allowed ways to issue this item: main (whole receiving package), sub (smaller package such as Dozen),
     * item (single unit). Items saved before this setup existed allow everything.
     *
     * @return array<int, string>
     */
    public function issueTokens(): array
    {
        $mode = (string) $this->issue_mode;
        if ($mode === '') {
            return $this->has_packages ? ['main', 'sub', 'item'] : ['item'];
        }

        return match ($mode) {
            'package' => ['main', 'sub'],
            'unit' => ['item'],
            'both' => ['main', 'sub', 'item'],
            default => array_values(array_intersect(['main', 'sub', 'item'], explode(',', $mode))),
        };
    }

    /**
     * Human readable receiving / issue unit, e.g. ['Box (12 Piece)', 'Box / Dozen / Piece'].
     *
     * @return array{receiving: string, issue: string}
     */
    public function receivingIssueLabels(): array
    {
        $this->loadMissing(['units', 'packageSpecs.package', 'packageSpecs.unit']);
        $tokens = $this->issueTokens();

        if (!$this->has_packages) {
            $unit = $this->receiving_unitID
                ? $this->units->firstWhere('unitID', (int) $this->receiving_unitID)
                : null;
            $name = $unit->unit_name ?? ($this->units->first()->unit_name ?? '-');

            return ['receiving' => $name, 'issue' => $name];
        }

        $specs = $this->packageSpecs;
        $root = $specs->first(fn ($s) => $s->parent_specID === null);
        $packName = $root?->package?->package_name ?? 'Package';

        $leaf = $root;
        $nested = false;
        while ($leaf && $leaf->has_sub_package) {
            $nested = true;
            $parentId = (int) $leaf->specID;
            $leaf = $specs->first(fn ($c) => (int) $c->parent_specID === $parentId);
        }

        $leafUnit = $leaf?->unit?->unit_name ?? 'Unit';
        $qty = $leaf ? ($leaf->content_quantity ?? $leaf->quantity) : null;
        $qtyText = $qty !== null ? rtrim(rtrim(number_format((float) $qty, 4, '.', ''), '0'), '.') : '?';

        $subSpec = $root && $root->has_sub_package
            ? $specs->first(fn ($c) => (int) $c->parent_specID === (int) $root->specID)
            : null;

        if ($nested && $subSpec && !$subSpec->has_sub_package && $subSpec->content_quantity !== null) {
            $total = (float) $subSpec->quantity * (float) $subSpec->content_quantity;
            $totalText = rtrim(rtrim(number_format($total, 4, '.', ''), '0'), '.');
            $receiving = $packName . ' (' . $totalText . ' ' . $leafUnit . ')';
        } elseif ($nested) {
            $receiving = $packName . ' (nested packages)';
        } else {
            $receiving = $packName . ' (' . $qtyText . ' ' . $leafUnit . ')';
        }
        $subName = $subSpec?->package?->package_name ?? 'Sub-package';

        $issueParts = [];
        if (in_array('main', $tokens, true)) {
            $issueParts[] = $packName;
        }
        if (in_array('sub', $tokens, true) && $subSpec) {
            $issueParts[] = $subName;
        }
        if (in_array('item', $tokens, true)) {
            $issueParts[] = $leafUnit;
        }
        $issue = $issueParts ? implode(' / ', $issueParts) : $packName;

        return ['receiving' => $receiving, 'issue' => $issue];
    }

    public function category()
    {
        return $this->belongsTo(StoreItemCategory::class, 'categoryID', 'categoryID');
    }

    public function measurementType()
    {
        return $this->belongsTo(StoreMeasurementType::class, 'measurement_typeID', 'measurement_typeID');
    }

    /** @deprecated Use units() - kept for legacy single-unit reference */
    public function unit()
    {
        return $this->belongsTo(StoreUnitOfMeasure::class, 'unitID', 'unitID');
    }

    public function units()
    {
        return $this->belongsToMany(
            StoreUnitOfMeasure::class,
            'store_item_units',
            'itemID',
            'unitID',
            'itemID',
            'unitID'
        )->orderBy('store_units_of_measure.unit_name');
    }

    public function packageSpecs()
    {
        return $this->hasMany(StoreItemPackageSpec::class, 'itemID', 'itemID')
            ->with(['package', 'unit']);
    }

    public function stockUnits()
    {
        return $this->hasMany(StoreStockUnit::class, 'itemID', 'itemID');
    }

    public function requisitions()
    {
        return $this->hasMany(StoreRequisition::class, 'itemID', 'itemID');
    }
}
