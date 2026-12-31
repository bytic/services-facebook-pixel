<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Tests\ServerSide;

use ByTIC\FacebookPixel\EventsFactory;
use ByTIC\FacebookPixel\Tests\TestCase;
use ByTIC\FacebookPixel\Utility\FacebookPixel;
use FacebookAds\Api;
use FacebookAds\Object\ServerSide\AsyncClient;
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

/**
 * Sends events through the Facebook SDK, with a mocked HTTP layer.
 */
class SendEventsTest extends TestCase
{
    /** @var RequestInterface[] */
    private array $requests = [];

    private ?Client $sdkClient = null;

    protected function setUp(): void
    {
        parent::setUp();

        Api::init(null, null, 'token', false);
        $this->sdkClient = AsyncClient::getInstance()->getClient();

        $handler = function (RequestInterface $request): PromiseInterface {
            $this->requests[] = $request;

            return Create::promiseFor(new Response(200, [], '{}'));
        };
        $this->setSdkClient(new Client(['handler' => HandlerStack::create($handler)]));

        FacebookPixel::setAccessToken('token');
    }

    protected function tearDown(): void
    {
        $this->setSdkClient($this->sdkClient);
        parent::tearDown();
    }

    public function testSendsEventWithUserAndCustomData()
    {
        FacebookPixel::pixel('111');
        FacebookPixel::setTestEventCode('TEST1');

        $event = EventsFactory::create('Lead', ['value' => 10, 'currency' => 'EUR'], 'event-1');
        $event->encodeUserProperty('email', 'User@example.com');
        FacebookPixel::sendEvent($event);

        self::assertCount(1, $this->requests);
        self::assertStringEndsWith('/111/events', $this->path(0));

        $body = (string) $this->requests[0]->getBody();
        self::assertStringContainsString('"event_name":"Lead"', $body);
        self::assertStringContainsString('"event_id":"event-1"', $body);
        self::assertStringContainsString('"custom_data":{"value":10,"currency":"eur"}', $body);
        self::assertStringContainsString('"em":["' . hash('sha256', 'user@example.com'), $body);
        self::assertStringContainsString('TEST1', $body);
    }

    public function testSendsEventWithoutProperties()
    {
        FacebookPixel::pixel('111');
        FacebookPixel::sendEvent(EventsFactory::create('CompleteRegistration'));

        self::assertCount(1, $this->requests);
    }

    public function testSendsToTheRequestedPixel()
    {
        FacebookPixel::pixel('111');
        FacebookPixel::pixel('222');

        FacebookPixel::sendEvent(EventsFactory::create('Lead'), '222');
        FacebookPixel::sendEvent(EventsFactory::create('Lead'), '333');

        self::assertStringEndsWith('/222/events', $this->path(0));
        self::assertStringEndsWith('/333/events', $this->path(1));
        self::assertCount(2, FacebookPixel::instance()->getPixels(), 'sending must not register a pixel');
    }

    private function path(int $index): string
    {
        return $this->requests[$index]->getUri()->getPath();
    }

    private function setSdkClient(?Client $client): void
    {
        $property = new \ReflectionProperty(AsyncClient::class, 'client');
        $property->setValue(AsyncClient::getInstance(), $client);
    }
}
