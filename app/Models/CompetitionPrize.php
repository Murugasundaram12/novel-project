<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionPrize extends Model
{
    protected $table = 'competition_prizes';

    protected $fillable = [
        'competition_id',
        'position',
        'title',
        'amount',
        'currency',
    ];

    protected $casts = [
        'position' => 'integer',
        'amount' => 'float',
    ];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class, 'competition_id');
    }

    public static function formatCurrencyAmount(?float $amount, string $currency = 'INR'): string
    {
        if ($amount === null) {
            return '';
        }
        $curr = strtoupper(trim($currency ?: 'INR'));
        $symbol = match ($curr) {
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => $curr . ' ',
        };

        $formatted = fmod($amount, 1.0) === 0.0
            ? number_format($amount, 0)
            : number_format($amount, 2);

        return $symbol . $formatted;
    }
}
