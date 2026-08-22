<?php
namespace App\Models;

class RoomType {
    public function __construct(
        public int $id,
        public string $name,
        public float $baseNightlyRate,
        public int $maxOccupancy,
        public array $amenities = ['WiFi', 'AC', 'Breakfast']
    ) {}
}