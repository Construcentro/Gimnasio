<?php

namespace App\Services;

use Carbon\Carbon;

class PaymentService
{
    public const RATE_DAILY = 5000;
    public const RATE_WEEKLY = 20000;
    public const RATE_BIWEEKLY = 35000;
    public const RATE_MONTHLY = 60000;

    /**
     * Calculate the cost based on the plan type or number of days.
     */
    public function calculateCost(string $type, ?int $customDays = null): int
    {
        return match ($type) {
            'daily' => ($customDays ?? 1) * self::RATE_DAILY,
            'weekly' => self::RATE_WEEKLY,
            'biweekly' => self::RATE_BIWEEKLY,
            'monthly' => self::RATE_MONTHLY,
            default => 0,
        };
    }

    /**
     * Calculate the end date based on start date and plan.
     */
    public function calculateEndDate(Carbon $startDate, string $type, ?int $customDays = null): Carbon
    {
        $date = $startDate->copy();

        return match ($type) {
            'daily' => $date->addDays($customDays ?? 1),
            'weekly' => $date->addWeek(),
            'biweekly' => $date->addWeeks(2),
            'monthly' => $date->addMonth(),
            default => $date,
        };
    }

    /**
     * Get days count for the plan.
     */
    public function getDaysCount(string $type, ?int $customDays = null): int
    {
        return match ($type) {
            'daily' => $customDays ?? 1,
            'weekly' => 7,
            'biweekly' => 14,
            'monthly' => 30, // Approximate, or calculate diff
            default => 0,
        };
    }
}
