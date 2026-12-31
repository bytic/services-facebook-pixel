<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Manager\Behaviours;

use ByTIC\FacebookPixel\FacebookPixel;
use ByTIC\FacebookPixel\ServerSide\EventRequestFactory;

/**
 *
 */
trait HasRequestsTrait
{
    /**
     * @param string|int|FacebookPixel|null $pixel the first pixel is used when empty
     */
    protected function createRequest($pixel): EventRequestFactory
    {
        $this->initialize();

        $pixel = $pixel instanceof FacebookPixel ? $pixel : $this->pixelForRequest($pixel);
        $request = EventRequestFactory::create($pixel->getPixelId());

        ///                ->setPartnerAgent($this->fbeHelper->getPartnerAgent())
        $testCode = $this->getTestEventCode();
        if ($testCode) {
            $request->setTestEventCode($testCode);
        }

        return $request;
    }

    /**
     * An id that is not registered is not added to the manager, so that sending an event does not
     * change what is rendered in the page.
     *
     * @param string|int|null $pixelId
     */
    private function pixelForRequest($pixelId): FacebookPixel
    {
        if (empty($pixelId)) {
            return $this->pixel();
        }

        return $this->pixels[$pixelId] ?? $this->createPixel($pixelId);
    }
}
