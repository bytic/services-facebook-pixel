<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Renderer\Events;

use ByTIC\FacebookPixel\Events\AbstractEvent;

/**
 *
 */
class EventProperties
{
    public static function for(AbstractEvent $event)
    {
        $properties = '{}';
        $properties = static::buildEventProperties($event, $properties);
        $properties = static::buildEventIdProperties($event, $properties);

        return $properties;
    }

    /**
     * @param $propertiesString
     *
     * @return string
     */
    protected static function buildEventProperties(AbstractEvent $event, $propertiesString)
    {
        $properties = $event->getProperties();
        if (count($properties) < 1) {
            return $propertiesString;
        }
        return JavaScript::object($properties);
    }

    /**
     * @param $properties
     *
     * @return mixed|string
     */
    protected static function buildEventIdProperties(AbstractEvent $event, $properties)
    {
        $eventId = $event->getEventId();
        if (!empty($eventId)) {
            $properties .= ', {eventID: ' . JavaScript::string($eventId) . '}';
        }

        return $properties;
    }
}
