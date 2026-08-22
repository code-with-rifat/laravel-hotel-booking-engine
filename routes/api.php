<?php

/**
 * API Routes Definition for laravel-hotel-booking-engine
 */

return [
    'GET /api/v1/health' => ['App\Controllers\ApiController', 'health'],
    'GET /api/v1/hotel-booking-engine' => ['App\Controllers\\HotelBookingEngineController', 'index'],
    'POST /api/v1/hotel-booking-engine' => ['App\Controllers\\HotelBookingEngineController', 'store'],
    'GET /api/v1/hotel-booking-engine/{id}' => ['App\Controllers\\HotelBookingEngineController', 'show'],
    'DELETE /api/v1/hotel-booking-engine/{id}' => ['App\Controllers\\HotelBookingEngineController', 'destroy']
];