<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Services\\HotelBookingEngineService;

class HotelBookingEngineServiceTest extends TestCase
{
    private HotelBookingEngineService $service;

    protected function setUp(): void
    {
        $this->service = new HotelBookingEngineService();
    }

    public function testHealthCheckReturnsTrue(): void
    {
        $this->assertTrue($this->service->healthCheck());
    }

    public function testProcessReturnsSuccessStatus(): void
    {
        $input = ['test_key' => 'test_value'];
        $result = $this->service->process($input);

        $this->assertIsArray($result);
        $this->assertEquals('success', $result['status']);
        $this->assertEquals($input, $result['data']);
    }
}