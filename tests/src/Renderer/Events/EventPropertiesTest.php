<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Tests\Renderer\Events;

use ByTIC\FacebookPixel\EventsFactory;
use ByTIC\FacebookPixel\FacebookPixel;
use ByTIC\FacebookPixel\Renderer\Events\EventProperties;
use ByTIC\FacebookPixel\Tests\TestCase;

/**
 *
 */
class EventPropertiesTest extends TestCase
{
    public function testRendersNestedProperties()
    {
        $event = EventsFactory::create('Lead', ['contents' => [['id' => 'a', 'quantity' => 2]], 'a-b' => 1], 'id-1');

        self::assertSame(
            '{contents:[{id:"a",quantity:2}],"a-b":1}, {eventID: \'id-1\'}',
            EventProperties::for($event)
        );
    }

    public function testValueThatLooksLikeAKeyIsKept()
    {
        $event = EventsFactory::create('Lead', ['content_name' => 'The "Run": 10 km'], 'id-1');

        self::assertSame('{content_name:"The \"Run\": 10 km"}, {eventID: \'id-1\'}', EventProperties::for($event));
    }

    public function testInvalidUtf8DoesNotBreakTheOutput()
    {
        $event = EventsFactory::create('Lead', ['content_name' => "Caf\xE9"], 'id-1');

        self::assertSame('{content_name:"Caf\ufffd"}, {eventID: \'id-1\'}', EventProperties::for($event));
    }

    public function testRenderedValuesCannotLeaveTheScript()
    {
        $event = EventsFactory::create('CustomEvent', ['content_name' => '</script><b>'], "1'</script>");
        $event->setEventName("Runner's</script>");
        $pixel = new FacebookPixel();
        $pixel->setPixelId('789');
        $pixel->addEvent($event);

        $html = $pixel->render('events');

        self::assertSame(1, substr_count($html, '</script>'));
        self::assertStringContainsString("'Runner\\u0027s\\u003C\\/script\\u003E'", $html);
    }
}
