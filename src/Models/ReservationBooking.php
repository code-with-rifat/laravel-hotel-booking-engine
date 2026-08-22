<?php
namespace App\Models;

class ReservationBooking {
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_CANCELLED = 'cancelled';

    public function __construct(
        public string $bookingReference,
        public int $guestId,
        public int $roomNumber,
        public string $checkInDate,
        public string $checkOutDate,
        public float $totalAmount,
        public string $status = self::STATUS_CONFIRMED
    ) {}
}