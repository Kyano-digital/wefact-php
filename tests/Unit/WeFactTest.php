<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use KyanoDigital\WeFact\Exceptions\WeFactException;
use KyanoDigital\WeFact\RateLimit;
use KyanoDigital\WeFact\WeFact;

function wefact(Response ...$responses): WeFact
{
    return new WeFact(
        apiKey: 'secret',
        http: new Client(['handler' => HandlerStack::create(new MockHandler($responses))]),
    );
}

it('returns the decoded response', function (): void {
    $client = wefact(new Response(200, [], '{"status":"success","debtor":{"Identifier":1}}'));

    expect($client->debtors()->show(['Identifier' => 1]))
        ->toBe(['status' => 'success', 'debtor' => ['Identifier' => 1]]);
});

it('exposes the rate limit headers of the last response', function (): void {
    $client = wefact(new Response(200, [
        'API-RateLimit-Remaining-Minute' => '195',
        'API-RateLimit-Remaining-Hour' => '3542',
        'API-RateLimit-Reset-Minute' => '1718012460',
        'API-RateLimit-Reset-Hour' => '1718012400',
    ], '{"status":"success"}'));

    expect($client->rateLimit())->toBeNull();

    $client->debtors()->list();

    expect($client->rateLimit())
        ->toBeInstanceOf(RateLimit::class)
        ->remainingMinute->toBe(195)
        ->remainingHour->toBe(3542)
        ->resetMinute->toBe(1718012460)
        ->resetHour->toBe(1718012400);
});

it('leaves rate limit values null when headers are missing', function (): void {
    $client = wefact(new Response(200, [], '{"status":"success"}'));

    $client->debtors()->list();

    expect($client->rateLimit())
        ->remainingMinute->toBeNull()
        ->resetHour->toBeNull();
});

it('throws on api errors', function (): void {
    wefact(new Response(200, [], '{"status":"error","errors":["Invalid debtor"]}'))
        ->debtors()->show(['Identifier' => 1]);
})->throws(WeFactException::class, 'WeFact API error for debtor/show: Invalid debtor');

it('throws with the api errors when blocked by the firewall', function (): void {
    $client = wefact(new Response(403, ['API-RateLimit-Remaining-Minute' => '0'], (string) json_encode([
        'controller' => 'invalid',
        'action' => 'invalid',
        'status' => 'error',
        'errors' => ['IP 127.0.0.1 currently in firewall'],
    ])));

    try {
        $client->debtors()->list();
    } catch (WeFactException $e) {
        expect($e->getApiErrors())->toBe(['IP 127.0.0.1 currently in firewall'])
            ->and($client->rateLimit()?->remainingMinute)->toBe(0);

        return;
    }

    $this->fail('Expected WeFactException');
});

it('throws on non-json responses', function (): void {
    wefact(new Response(500, [], 'Internal Server Error'))->debtors()->list();
})->throws(WeFactException::class, 'unexpected response (HTTP 500)');
