<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function pickup_point()
    {
        return $this->belongsTo(PickupPoint::class);
    }

    public function refund_request()
    {
        return $this->hasOne(RefundRequest::class);
    }

    /**
     * Decode stored size_measurements JSON safely.
     */
    public function getDecodedMeasurementsAttribute(): ?array
    {
        if (empty($this->size_measurements)) {
            return null;
        }
        $decoded = is_array($this->size_measurements)
            ? $this->size_measurements
            : json_decode($this->size_measurements, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Format stored measurements into a concise readable string (e.g. "Collar: 15.75\", Chest: 39.25\"").
     */
    public function getFormattedMeasurementsAttribute(): string
    {
        $data = $this->decoded_measurements;
        if (empty($data)) {
            return '';
        }
        if (!empty($data['display'])) {
            return (string) $data['display'];
        }
        $in = $data['in'] ?? [];
        if (empty($in) || !is_array($in)) {
            return '';
        }
        $parts = [];
        foreach ($in as $col => $val) {
            if ($val !== '' && $val !== null) {
                $parts[] = $col . ': ' . $val . '"';
            }
        }
        return implode(', ', $parts);
    }
}
