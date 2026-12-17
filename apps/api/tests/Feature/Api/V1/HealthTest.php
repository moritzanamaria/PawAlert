<?php

it('returns an ok status from the health endpoint', function () {
    $this->getJson('/api/v1/health')
        ->assertOk()
        ->assertJson([
            'status' => 'ok',
            'service' => 'pawalert-api',
            'version' => 'v1',
        ])
        ->assertJsonStructure(['status', 'service', 'version', 'time']);
});

it('returns json for unknown api routes', function () {
    $this->getJson('/api/v1/does-not-exist')
        ->assertNotFound()
        ->assertHeader('Content-Type', 'application/json');
});
