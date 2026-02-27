<?php
namespace ZPMLabs\MailcowSdk\Test\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use ZPMLabs\MailcowSdk\Api\AddressRewritingApi;
use ZPMLabs\MailcowSdk\ApiException;
use ZPMLabs\MailcowSdk\Configuration;
use ZPMLabs\MailcowSdk\Model\CreateAlias200Response;
use ZPMLabs\MailcowSdk\Model\CreateBCCMapRequest;
use ZPMLabs\MailcowSdk\Model\InlineObject;

class AddressRewritingApiTest extends TestCase
{
    private function fixture(string $name): string
    {
        return (string) file_get_contents(__DIR__ . '/../fixtures/address_rewriting/' . $name);
    }

    public function testCreateBCCMapBuildsRequestAndMapsResponse(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                $this->fixture('create_bcc_success.json')
            ),
        ]);
        $handlerStack = HandlerStack::create($mock);
        $handlerStack->push(Middleware::history($history));

        $client = new Client(['handler' => $handlerStack]);
        $config = new Configuration();
        $config->setHost('https://mailcow.example.test');
        $config->setApiKey('X-API-Key', 'secret-api-key');
        $api = new AddressRewritingApi($client, $config);

        $payload = new CreateBCCMapRequest([
            'active' => 1,
            'bcc_dest' => 'bcc@example.test',
            'local_dest' => 'sender@example.test',
            'type' => 'sender',
        ]);
        $response = $api->createBCCMap($payload);

        $this->assertInstanceOf(CreateAlias200Response::class, $response);
        $this->assertSame('success', $response->getType());
        $this->assertSame(['created'], $response->getMsg());
        $this->assertSame(['bcc-map'], $response->getLog());

        $this->assertCount(1, $history);
        $request = $history[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/v1/add/bcc', $request->getUri()->getPath());
        $this->assertSame('secret-api-key', $request->getHeaderLine('X-API-Key'));
        $this->assertStringContainsString('application/json', $request->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('application/json', $request->getHeaderLine('Accept'));

        $body = json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(
            [
                'active' => 1,
                'bcc_dest' => 'bcc@example.test',
                'local_dest' => 'sender@example.test',
                'type' => 'sender',
            ],
            $body
        );
    }

    public function testGetBCCMapBuildsEncodedPathAndAppliesApiKeyAuth(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '[]'),
        ]);
        $handlerStack = HandlerStack::create($mock);
        $handlerStack->push(Middleware::history($history));

        $client = new Client(['handler' => $handlerStack]);
        $config = new Configuration();
        $config->setHost('https://mailcow.example.test');
        $config->setApiKey('X-API-Key', 'config-api-key');
        $api = new AddressRewritingApi($client, $config);

        $api->getBCCMap('domain/test id');

        $this->assertCount(1, $history);
        $request = $history[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/api/v1/get/bcc/domain%2Ftest%20id', $request->getUri()->getPath());
        $this->assertSame('config-api-key', $request->getHeaderLine('X-API-Key'));
    }

    public function testCreateBCCMapMaps401ToApiExceptionWithResponseObjectAndRequestId(): void
    {
        $mock = new MockHandler([
            new Response(
                401,
                [
                    'Content-Type' => 'application/json',
                    'x-request-id' => 'req-401',
                ],
                $this->fixture('create_bcc_401.json')
            ),
        ]);
        $client = new Client(['handler' => HandlerStack::create($mock)]);
        $config = new Configuration();
        $config->setHost('https://mailcow.example.test');
        $api = new AddressRewritingApi($client, $config);

        try {
            $api->createBCCMap(new CreateBCCMapRequest(['type' => 'sender']));
            $this->fail('Expected ApiException for 401 response');
        } catch (ApiException $e) {
            $this->assertSame(401, $e->getCode());
            $this->assertStringContainsString('/api/v1/add/bcc', $e->getMessage());
            $this->assertSame(['req-401'], $e->getResponseHeaders()['x-request-id']);
            $responseBody = json_decode((string) $e->getResponseBody(), true, 512, JSON_THROW_ON_ERROR);
            $this->assertSame('danger', $responseBody['type']);
            $this->assertInstanceOf(InlineObject::class, $e->getResponseObject());
            $this->assertSame('danger', $e->getResponseObject()->getType());
        }
    }
}
