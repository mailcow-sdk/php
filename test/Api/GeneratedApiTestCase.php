<?php

namespace ZPMLabs\MailcowSdk\Test\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ZPMLabs\MailcowSdk\ApiException;
use ZPMLabs\MailcowSdk\Configuration;

abstract class GeneratedApiTestCase extends TestCase
{
    abstract protected function getApiClassName(): string;

    protected function createApi(array $responses, array &$history): object
    {
        $mock = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));

        $client = new Client(['handler' => $stack]);
        $config = new Configuration();
        $config->setHost('https://mailcow.example.test');
        $config->setApiKey('X-API-Key', 'test-api-key');

        $class = $this->getApiClassName();
        return new $class($client, $config);
    }

    protected function buildArgs(ReflectionMethod $method): array
    {
        $args = [];
        foreach ($method->getParameters() as $parameter) {
            if ($parameter->isDefaultValueAvailable()) {
                continue;
            }
            $args[] = $this->sampleValueFor($parameter);
        }

        return $args;
    }

    protected function sampleValueFor(ReflectionParameter $parameter): mixed
    {
        $name = $parameter->getName();
        $type = $parameter->getType();

        if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
            $className = $type->getName();
            if (class_exists($className)) {
                try {
                    return new $className();
                } catch (\Throwable) {
                    return null;
                }
            }
        }

        if ($type instanceof ReflectionNamedType) {
            return match ($type->getName()) {
                'int' => 10,
                'float' => 1.0,
                'bool' => true,
                'array' => [],
                default => $this->sampleString($name),
            };
        }

        return $this->sampleString($name);
    }

    protected function sampleString(string $name): string
    {
        return match (true) {
            str_contains($name, 'mailbox') => 'user@example.test',
            str_contains($name, 'domain') => 'example.test',
            str_contains($name, 'count') => '10',
            str_contains($name, 'x_api_key') => 'header-api-key',
            default => 'value/with space',
        };
    }

    protected function requestMethods(): array
    {
        $class = new ReflectionClass($this->getApiClassName());
        $methods = array_filter(
            $class->getMethods(ReflectionMethod::IS_PUBLIC),
            static fn (ReflectionMethod $method) => str_ends_with($method->getName(), 'Request')
        );

        usort(
            $methods,
            static fn (ReflectionMethod $a, ReflectionMethod $b) => strcmp($a->getName(), $b->getName())
        );

        return $methods;
    }

    public function requestBuilderProvider(): array
    {
        $rows = [];
        foreach ($this->requestMethods() as $method) {
            $rows[$method->getName()] = [$method->getName(), $this->buildArgs($method)];
        }
        return $rows;
    }

    /** @dataProvider requestBuilderProvider */
    public function testRequestBuilderBuildsMethodPathHeadersAndBody(string $requestBuilder, array $args): void
    {
        $history = [];
        $api = $this->createApi([new Response(200, ['Content-Type' => 'application/json'], '[{}]')], $history);

        $request = $api->{$requestBuilder}(...$args);
        $body = (string) $request->getBody();
        $path = $request->getUri()->getPath();
        $query = $request->getUri()->getQuery();

        $this->assertNotSame('', $request->getMethod());
        $this->assertStringStartsWith('/api/v1/', $path);
        $this->assertStringNotContainsString('{', $path);
        $this->assertSame('test-api-key', $request->getHeaderLine('X-API-Key'));
        $this->assertNotSame('', $request->getHeaderLine('Accept'));

        if ($body !== '') {
            $decoded = json_decode($body, true);
            $this->assertIsArray($decoded);
            $this->assertStringContainsString('application/json', $request->getHeaderLine('Content-Type'));
        }

        if ($query !== '') {
            parse_str($query, $parsedQuery);
            $this->assertIsArray($parsedQuery);
        }

        foreach ($args as $arg) {
            if (!is_string($arg)) {
                continue;
            }
            if (str_contains($arg, '/')) {
                $this->assertFalse(str_contains($path, $arg), 'Raw slash-containing value should be URL-encoded in path.');
            }
            if (str_contains($arg, ' ')) {
                $this->assertFalse(str_contains($path, $arg), 'Raw space-containing value should be URL-encoded in path.');
            }
        }
    }

    public function testFirstOperationReturnsWithHttpInfoAndUsesAuthHeader(): void
    {
        $requestMethods = $this->requestMethods();
        $this->assertNotEmpty($requestMethods);

        $firstOperation = substr($requestMethods[0]->getName(), 0, -7);
        $withHttpInfo = $firstOperation . 'WithHttpInfo';
        $method = new ReflectionMethod($this->getApiClassName(), $withHttpInfo);
        $args = $this->buildArgs($method);

        $history = [];
        $api = $this->createApi([new Response(200, ['Content-Type' => 'application/json'], '[{}]')], $history);

        [$data, $statusCode, $headers] = $api->{$withHttpInfo}(...$args);

        $this->assertSame(200, $statusCode);
        $this->assertIsArray($headers);
        $this->assertTrue($data === null || is_array($data) || is_object($data));
        $this->assertCount(1, $history);
        $this->assertSame('test-api-key', $history[0]['request']->getHeaderLine('X-API-Key'));
    }

    public function testFirstOperationMapsServerErrorsToApiException(): void
    {
        $requestMethods = $this->requestMethods();
        $this->assertNotEmpty($requestMethods);

        $firstOperation = substr($requestMethods[0]->getName(), 0, -7);
        $method = new ReflectionMethod($this->getApiClassName(), $firstOperation);
        $args = $this->buildArgs($method);

        $history = [];
        $api = $this->createApi(
            [
                new Response(
                    500,
                    ['Content-Type' => 'application/json', 'x-request-id' => 'req-500'],
                    '{"type":"danger","msg":"server error"}'
                ),
            ],
            $history
        );

        try {
            $api->{$firstOperation}(...$args);
            $this->fail('Expected ApiException for non-2xx status.');
        } catch (ApiException $exception) {
            $this->assertSame(500, $exception->getCode());
            $this->assertSame(['req-500'], $exception->getResponseHeaders()['x-request-id']);
            $this->assertStringContainsString('server error', (string) $exception->getResponseBody());
            $this->assertStringContainsString('/api/v1/', $exception->getMessage());
        }
    }
}
