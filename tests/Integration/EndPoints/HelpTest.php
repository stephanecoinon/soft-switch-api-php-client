<?php

namespace Tests\Integration\EndPoints;

use Mockery;
use StephaneCoinon\SoftSwitch\Api;
use Tests\TestCase;

class HelpTest extends TestCase
{
    /** @test */
    public function help_page_can_be_fetched()
    {
        $api = Mockery::mock(Api::class)->makePartial();
        $helpContent = "reqtype - Request type\naction - Action type\nmore - Additional parameters";
        $api->shouldReceive('get')
            ->with('HELP')
            ->andReturn($this->mockResponse($helpContent));

        $response = $api->help();

        $this->assertStringContainsString('reqtype - Request type', $response);
    }

    private function mockResponse($body)
    {
        $response = Mockery::mock();
        $response->shouldReceive('getBody')->andReturn($body);
        return $response;
    }
}
