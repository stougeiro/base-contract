<?php declare(strict_types=1);

use Sourcerer\Contract\Error\HttpException;
use STDW\Http\Response;
use Tests\Fixtures\FakeRequest;
use Tests\Fixtures\OkController;
use Tests\Fixtures\PurgeController;

test('controller answers options with 204 and allow header', function () {
    $controller = new OkController();
    $accumulated = (new Response())
        ->withHeader('X-Base', '1')
        ->withHeader('Content-Type', 'text/plain')
        ->withHeader('Content-Length', '7')
        ->withBody('ignored');

    $result = $controller->process(
        new FakeRequest('OPTIONS', 'http://localhost/users/1'),
        $accumulated,
        fn ($request, $response) => $response,
    );

    expect($result->getStatus())->toBe(204)
        ->and($result->getHeader('Allow'))->toBe('GET, OPTIONS')
        ->and($result->getHeader('X-Base'))->toBe('1')
        ->and($result->hasHeader('Content-Type'))->toBeFalse()
        ->and($result->hasHeader('Content-Length'))->toBeFalse()
        ->and($result->getBody())->toBeNull();
});

test('controller dispatches an allowed verb to its handler', function () {
    $request = new FakeRequest('GET', 'http://localhost/users/42');
    $request->withAttribute('id', '42');

    $result = (new OkController())->process(
        $request,
        new Response(),
        fn ($req, $res) => $res,
    );

    expect($result->getStatus())->toBe(200)
        ->and($result->getBody())->toBe('user:42');
});

test('controller rejects a verb outside the allowed list', function () {
    $error = null;

    try {
        (new OkController())->process(
            new FakeRequest('POST', 'http://localhost/users/42'),
            new Response(),
            fn ($req, $res) => $res,
        );
    } catch (HttpException $exception) {
        $error = $exception;
    }

    expect($error)->toBeInstanceOf(HttpException::class)
        ->and($error->status())->toBe(405)
        ->and($error->headers())->toBe(['Allow' => 'GET, OPTIONS']);
});

test('controller accepts a custom method implemented by an extension enum', function () {
    $result = (new PurgeController())->process(
        new FakeRequest('PURGE', 'http://localhost/cache'),
        new Response(),
        fn ($req, $res) => $res,
    );

    expect($result->getBody())->toBe('purge');
});

test('custom methods are included in the allow header', function () {
    $result = (new PurgeController())->process(
        new FakeRequest('OPTIONS', 'http://localhost/cache'),
        new Response(),
        fn ($req, $res) => $res,
    );

    expect($result->getHeader('Allow'))->toBe('GET, PURGE, OPTIONS');
});

test('custom methods produce a consistent 405 response', function () {
    $error = null;

    try {
        (new PurgeController())->process(
            new FakeRequest('POST', 'http://localhost/cache'),
            new Response(),
            fn ($req, $res) => $res,
        );
    } catch (HttpException $exception) {
        $error = $exception;
    }

    expect($error)->toBeInstanceOf(HttpException::class)
        ->and($error->status())->toBe(405)
        ->and($error->headers())->toBe(['Allow' => 'GET, PURGE, OPTIONS']);
});

test('controller exposes the accumulated options response', function () {
    $controller = new OkController();

    $controller->process(
        new FakeRequest('GET', 'http://localhost/users/42'),
        new Response(),
        fn ($req, $res) => $res,
    );

    $result = $controller->options();

    expect($result->getStatus())->toBe(204)
        ->and($result->getHeader('Allow'))->toBe('GET, OPTIONS')
        ->and($result->getBody())->toBeNull();
});
