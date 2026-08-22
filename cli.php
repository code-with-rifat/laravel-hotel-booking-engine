<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\\HotelBookingEngineController;

echo "========================================\n";
echo " Laravel Hotel & Room Reservation Engine CLI Engine\n";
echo "========================================\n\n";

$controller = new HotelBookingEngineController();
$status = $controller->status();

echo "Service: " . $status['service'] . "\n";
echo "Version: " . $status['version'] . "\n";
echo "Status:  " . $status['status'] . "\n\n";
echo "System Ready.\n";