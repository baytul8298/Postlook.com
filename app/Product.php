<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App;

class Product extends Model
{
    protected $fillable = [
        'name', 'subtitle', 'short_description', 'added_by', 'user_id',
        'category_id', 'subcategory_id', 'subsubcategory_id', 'brand_id',
        'video_provider', 'video_link', 'unit_price', 'purchase_price',
        'unit', 'fabric_composition', 'fit_type', 'model_info', 'care_instructions',
        'size_guide_id', 'size_chart_columns', 'size_chart_note', 'trust_badges', 'badge_text', 'is_eco_certified',
        'is_new_arrival', 'slug', 'colors', 'choice_options', 'variations', 'current_stock'
    ];

    protected $casts = [
        'trust_badges' => 'array',
        'size_chart_columns' => 'array',
        'is_eco_certified' => 'boolean',
        'is_new_arrival' => 'boolean',
    ];

    public function getTranslation($field = '', $lang = false){
      $lang = $lang == false ? App::getLocale() : $lang;
      $product_translations = $this->hasMany(ProductTranslation::class)->where('lang', $lang)->first();
      return $product_translations != null ? $product_translations->$field : $this->$field;
    }

    public function product_translations(){
    	return $this->hasMany(ProductTranslation::class);
    }

    public function category(){
    	return $this->belongsTo(Category::class);
    }

    public function brand(){
    	return $this->belongsTo(Brand::class);
    }

    public function user(){
    	return $this->belongsTo(User::class);
    }

    public function orderDetails(){
    return $this->hasMany(OrderDetail::class);
    }

    public function reviews(){
    return $this->hasMany(Review::class)->where('status', 1);
    }

    public function wishlists(){
    return $this->hasMany(Wishlist::class);
    }

    public function stocks(){
    return $this->hasMany(ProductStock::class);
    }

    public function sizeGuide(){
        return $this->belongsTo(SizeGuide::class, 'size_guide_id');
    }

    public function collections(){
        return $this->belongsToMany(Collection::class, 'collection_product', 'product_id', 'collection_id')
            ->withPivot('sort_order');
    }

    public function traceability(){
        return $this->hasMany(ProductTraceability::class, 'product_id');
    }

    public function sizeMeasurements(){
        return $this->hasMany(ProductSizeMeasurement::class, 'product_id')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Build unified size chart data (columns, rows in IN & CM, and lookup map by size).
     * Prefers per-product sizeMeasurements; falls back to linked sizeGuide if present.
     */
    public function getSizeChartData(): array
    {
        $measurements = $this->relationLoaded('sizeMeasurements')
            ? $this->sizeMeasurements
            : $this->sizeMeasurements()->get();

        if ($measurements->isNotEmpty()) {
            $columns = is_array($this->size_chart_columns) && !empty($this->size_chart_columns)
                ? array_values($this->size_chart_columns)
                : array_keys($measurements->first()->measurements_in ?? []);

            $rows = [];
            $bySize = [];
            foreach ($measurements as $m) {
                $inMap = is_array($m->measurements_in) ? $m->measurements_in : [];
                $cmMap = is_array($m->measurements_cm) ? $m->measurements_cm : [];
                $inRow = [];
                $cmRow = [];
                foreach ($columns as $col) {
                    $inVal = $inMap[$col] ?? '';
                    $cmVal = $cmMap[$col] ?? ($inVal !== '' ? ProductSizeMeasurement::toCm($inVal) : '');
                    $inRow[$col] = $inVal;
                    $cmRow[$col] = $cmVal;
                }
                $rows[] = [
                    'size' => $m->size_label,
                    'in' => $inRow,
                    'cm' => $cmRow,
                ];
                $bySize[strtolower(trim($m->size_label))] = [
                    'size' => $m->size_label,
                    'in' => $inRow,
                    'cm' => $cmRow,
                ];
            }

            return [
                'has_data' => true,
                'source' => 'product',
                'note' => $this->size_chart_note ?: 'Expected Deviation < 3%',
                'columns' => $columns,
                'rows' => $rows,
                'by_size' => $bySize,
            ];
        }

        if ($this->sizeGuide) {
            $sg = $this->sizeGuide;
            $rawCols = is_array($sg->columns_json) ? $sg->columns_json : [];
            // First column is usually "Size"
            $columns = count($rawCols) > 1 ? array_slice($rawCols, 1) : $rawCols;
            $isCmSource = strtolower((string) $sg->unit) === 'cm';
            $rows = [];
            $bySize = [];

            foreach ($sg->rows_json ?? [] as $rawRow) {
                if (!is_array($rawRow) || empty($rawRow)) {
                    continue;
                }
                $sizeLabel = trim((string) ($rawRow[0] ?? ''));
                $vals = array_slice($rawRow, 1);
                $inRow = [];
                $cmRow = [];
                foreach ($columns as $idx => $col) {
                    $val = trim((string) ($vals[$idx] ?? ''));
                    if ($isCmSource) {
                        $cmRow[$col] = $val;
                        $inRow[$col] = $val !== '' ? ProductSizeMeasurement::toIn($val) : '';
                    } else {
                        $inRow[$col] = $val;
                        $cmRow[$col] = $val !== '' ? ProductSizeMeasurement::toCm($val) : '';
                    }
                }
                $rows[] = [
                    'size' => $sizeLabel,
                    'in' => $inRow,
                    'cm' => $cmRow,
                ];
                if ($sizeLabel !== '') {
                    $bySize[strtolower($sizeLabel)] = [
                        'size' => $sizeLabel,
                        'in' => $inRow,
                        'cm' => $cmRow,
                    ];
                }
            }

            if (!empty($rows)) {
                return [
                    'has_data' => true,
                    'source' => 'size_guide',
                    'note' => $sg->fit_note ?: 'Expected Deviation < 3%',
                    'columns' => $columns,
                    'rows' => $rows,
                    'by_size' => $bySize,
                ];
            }
        }

        return [
            'has_data' => false,
            'source' => null,
            'note' => '',
            'columns' => [],
            'rows' => [],
            'by_size' => [],
        ];
    }

    /**
     * Get formatted measurement payload for a specific size label (used in Cart & OrderDetail).
     */
    public function getMeasurementForSize(?string $sizeLabel): ?array
    {
        if (!$sizeLabel) {
            return null;
        }
        $chart = $this->getSizeChartData();
        if (!$chart['has_data']) {
            return null;
        }
        $key = strtolower(trim($sizeLabel));
        if (!isset($chart['by_size'][$key])) {
            return null;
        }
        $entry = $chart['by_size'][$key];
        $partsIn = [];
        foreach ($entry['in'] as $col => $val) {
            if ($val !== '' && $val !== null) {
                $partsIn[] = $col . ': ' . $val . '"';
            }
        }
        return [
            'size' => $entry['size'],
            'in' => $entry['in'],
            'cm' => $entry['cm'],
            'display' => implode(', ', $partsIn),
        ];
    }
}
