<?php

namespace Tests\Integration\EndPoints;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Mockery;
use StephaneCoinon\SoftSwitch\Api;
use StephaneCoinon\SoftSwitch\Models\PeerCount;
use Tests\TestCase;

class CountPeersTest extends TestCase
{
    /** @test */
    public function peers_count_can_be_fetched()
    {
        $api = Mockery::mock(Api::class)->makePartial();
        $api->shouldReceive('getJson')
            ->with('COUNTPEERS')
            ->andReturn([
                'total' => 42,
                'node1' => 20,
                'node2' => 22,
            ]);

        $response = $api->countPeers();

        $this->assertInstanceOf(PeerCount::class, $response);
        $this->assertGreaterThan(0, $response->total);
        $this->assertEquals($response->total, array_sum($response->nodes));
    }
}
