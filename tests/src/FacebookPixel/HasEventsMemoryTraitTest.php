<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Tests\FacebookPixel;

use ByTIC\FacebookPixel\Events\CompleteRegistration;
use ByTIC\FacebookPixel\EventsFactory;
use ByTIC\FacebookPixel\FacebookPixel;
use ByTIC\FacebookPixel\FlashMemory\EventsMemory;
use ByTIC\FacebookPixel\Tests\TestCase;
use ByTIC\FacebookPixel\Utility\FacebookPixel as FacebookPixelFacade;

/**
 * Class HasEventsMemoryTraitTest.
 */
class HasEventsMemoryTraitTest extends TestCase
{
    public function testAddEventInMemory()
    {
        $pixel = new FacebookPixel();
        $pixel->setPixelId('789');
        $pixel->addEventInMemory(EventsFactory::create('CompleteRegistration'));

        $data = $_SESSION[EventsMemory::$sessionKey]['789'];
        $event = unserialize($data['CompleteRegistration']);
        self::assertInstanceOf(CompleteRegistration::class, $event);
    }

    public function testImportEventsFromMemoryOnRender()
    {
        $memory = new EventsMemory(789);
        $memory->addEvent(EventsFactory::create('CompleteRegistration'));
        $memory->addEvent(EventsFactory::create('AddToCart'));

        $pixel = new FacebookPixel();
        $pixel->setPixelId('789');
        $html = $pixel->render();

        self::assertStringContainsString("'trackSingle', '789', 'CompleteRegistration'", $html);
        self::assertStringContainsString("'trackSingle', '789', 'AddToCart'", $html);
    }

    public function testEveryPixelImportsItsOwnEvents()
    {
        (new EventsMemory('1'))->addEvent(EventsFactory::create('Lead'));
        (new EventsMemory('2'))->addEvent(EventsFactory::create('Donate'));

        FacebookPixelFacade::pixel('1');
        FacebookPixelFacade::pixel('2');
        $html = FacebookPixelFacade::render();

        self::assertStringContainsString("'trackSingle', '1', 'Lead'", $html);
        self::assertStringContainsString("'trackSingle', '2', 'Donate'", $html);
        self::assertCount(2, FacebookPixelFacade::instance()->getPixelsEvents());

        FacebookPixelFacade::render();
        self::assertCount(2, FacebookPixelFacade::instance()->getPixelsEvents());
    }

    public function testIntegerPixelId()
    {
        $pixel = new FacebookPixel();
        $pixel->setPixelId(789);
        $pixel->addEvent(EventsFactory::create('Lead'));

        self::assertStringContainsString("'trackSingle', '789', 'Lead'", $pixel->render());
    }
}
