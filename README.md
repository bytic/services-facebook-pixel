# Facebook (Meta) Pixel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/facebook-pixel.svg?style=flat-square)](https://packagist.org/packages/bytic/facebook-pixel)
[![Tests](https://github.com/bytic/services-facebook-pixel/actions/workflows/tests.yml/badge.svg)](https://github.com/bytic/services-facebook-pixel/actions/workflows/tests.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/facebook-pixel.svg?style=flat-square)](https://packagist.org/packages/bytic/facebook-pixel)

Renders the Facebook Pixel code and its events in a page, and sends the same events from the server
with the Conversions API.

## Installation

```bash
composer require bytic/facebook-pixel
```

It needs PHP 8.0 or newer and works with versions 24 to 27 of
[facebook/php-business-sdk](https://github.com/facebook/facebook-php-business-sdk). The version of
the SDK decides which version of the Graph API is called. To stay on one, require it in your project:

```bash
composer require facebook/php-business-sdk:^24.0
```

## In the page

```php
use ByTIC\FacebookPixel\EventsFactory;
use ByTIC\FacebookPixel\Utility\FacebookPixel;

FacebookPixel::pixel('PIXEL_ID');

// For all pixels, or only for the one given as the second argument
FacebookPixel::addEvent(EventsFactory::createLead(['value' => 10, 'currency' => 'EUR']));

// Kept in the session and rendered by the next page, for example after a redirect
FacebookPixel::addEventInMemory(EventsFactory::createDonate());

echo FacebookPixel::render();         // base code and events
echo FacebookPixel::render('events'); // only the events
```

## From the server

```php
FacebookPixel::setAccessToken('ACCESS_TOKEN');
FacebookPixel::setTestEventCode('TEST_CODE'); // optional

$event = EventsFactory::createLead(['value' => 10, 'currency' => 'EUR']);
$event->encodeUserProperty('email', 'user@example.com');

FacebookPixel::sendEvent($event);             // to the first pixel
FacebookPixel::sendEvent($event, 'PIXEL_ID'); // to this pixel
```

Use the same event object, or the same event id, in the page and on the server, so that Facebook
counts the event once.

## Tests

```bash
composer install
vendor/bin/phpunit --no-coverage
```

##### Inspiration
* https://github.com/facebookincubator/facebook-for-magento2
