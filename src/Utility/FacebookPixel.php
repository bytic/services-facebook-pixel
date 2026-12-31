<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Utility;

use ByTIC\FacebookPixel\Events\AbstractEvent;
use ByTIC\FacebookPixel\FacebookPixelManager;

/**
 * @method static void setAccessToken($accessToken)
 * @method static void addEvent(AbstractEvent $event, $pixelId = null)
 * @method static void addEventInMemory(AbstractEvent $event, $pixelId = null)
 * @method static void sendEvent(AbstractEvent $event, $pixelId = null)
 * @method static void sendEvents(AbstractEvent[] $events, $pixelId = null)
 * @method static string render($options = null)
 * @method static string getAccessToken()
 * @method static void setTestEventCode($test_event_code)
 * @method static \ByTIC\FacebookPixel\FacebookPixel pixel($id = null)
 */
class FacebookPixel
{
    /**
     * @return false|mixed
     */
    public static function __callStatic(string $method, array $parameters)
    {
        return call_user_func_array([static::instance(), $method], $parameters);
    }

    public static function instance($reset = false): FacebookPixelManager
    {
        static $instance;
        if ($reset || !($instance instanceof FacebookPixelManager)) {
            $instance = new FacebookPixelManager();
        }

        return $instance;
    }
}
