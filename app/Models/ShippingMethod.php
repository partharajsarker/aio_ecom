<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'config',
        'active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'config' => 'array',
        'active' => 'boolean',
    ];

    /**
     * Calculate shipping cost.
     */
    public function calculateCost(float $weight = 0, float $amount = 0): float
    {
        if (! $this->active) {
            return 0;
        }

        $config = $this->config;

        switch ($this->type) {
            case 'flat':
                return $config['rate'] ?? 0;
            case 'weight':
                $rate = $config['rate_per_kg'] ?? 0;

                return $weight * $rate;
            case 'table':
                $ranges = $config['ranges'] ?? [];
                foreach ($ranges as $range) {
                    if ($amount >= $range['min'] && $amount <= $range['max']) {
                        return $range['cost'];
                    }
                }

                return $config['default_rate'] ?? 0;
            default:
                return 0;
        }
    }
}
