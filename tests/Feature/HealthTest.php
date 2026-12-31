<?php

use function Pest\Laravel\getJson;

it('returns ok status from health endpoint', function () {
    $response = getJson('/api/health');

    $response
        ->assertOk()
        ->assertJson([
            'status' => 'ok',
            'service' => 'RecruitForm API',
            'version' => '1.0.0',
        ])
        ->assertJsonStructure([
            'status',
            'service',
            'version',
            'timestamp',
        ]);
});

it('returns valid ISO timestamp', function () {
    $response = getJson('/api/health');

    $timestamp = $response->json('timestamp');

    expect($timestamp)->not->toBeNull();
    expect(fn () => new \DateTimeImmutable($timestamp))->not->toThrow(\Exception::class);
});
