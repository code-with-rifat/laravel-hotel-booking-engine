<?php
namespace App\Controllers;

use App\Models\ReservationBooking;
use App\Services\RoomAvailabilityChecker;

class ReservationApiController {
    public function __construct(private RoomAvailabilityChecker $checker) {}

    public function createReservation(array $data): array {
        $cost = $this->checker->calculateDynamicStayPrice($data['base_rate'] ?? 120.0, $data['check_in'], $data['check_out']);
        $booking = new ReservationBooking(
            bookingReference: 'HTL-' . strtoupper(bin2hex(random_bytes(4))),
            guestId: $data['guest_id'] ?? 1,
            roomNumber: $data['room_number'] ?? 204,
            checkInDate: $data['check_in'],
            checkOutDate: $data['check_out'],
            totalAmount: $cost
        );

        return ['status' => 'success', 'booking' => $booking];
    }
}