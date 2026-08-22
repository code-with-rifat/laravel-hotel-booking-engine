<?php
namespace App\Services;

class RoomAvailabilityChecker {
    public function isAvailable(int $roomNumber, string $checkIn, string $checkOut): bool {
        // Query database date range overlap check
        return true;
    }

    public function calculateDynamicStayPrice(float $baseRate, string $checkIn, string $checkOut): float {
        $nights = max(1, (strtotime($checkOut) - strtotime($checkIn)) / 86400);
        $weekendMultiplier = 1.15; // 15% weekend premium
        return round($baseRate * $nights * $weekendMultiplier, 2);
    }
}