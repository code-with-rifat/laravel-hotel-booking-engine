<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\\HotelBookingEngineController;

header('Content-Type: application/json; charset=utf-8');

$controller = new HotelBookingEngineController();
$action = $_GET['action'] ?? 'status';

if ($action === 'status') {
    echo json_encode($controller->status(), JSON_PRETTY_PRINT);
} else {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    echo json_encode($controller->handleRequest($input), JSON_PRETTY_PRINT);
}