<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Closure;
use Municipio\PostObject\PostObjectInterface;
use Municipio\Schema\GeoCoordinates;
use WpService\Contracts\__;

/**
 * Creates the map pin of a place from its geo coordinates.
 */
class PinFactory
{
    private const TOOLTIP_EXCERPT_WORD_COUNT = 20;

    /**
     * @param Closure $getExcerpt fn(PostObjectInterface $post, int $nbrOfWords): string
     */
    public function __construct(
        private __ $wpService,
        private Closure $getExcerpt,
    ) {}

    /**
     * Create the pin of a place, or null when the place has no coordinates.
     */
    public function create(PostObjectInterface $post): ?array
    {
        $geo = $post->getSchemaProperty('geo');

        if (!$geo instanceof GeoCoordinates) {
            return null;
        }

        $lat = $geo->getProperty('latitude');
        $lng = $geo->getProperty('longitude');

        if (!is_numeric($lat) || !is_numeric($lng)) {
            return null;
        }

        return [
            'lat' => (float) $lat,
            'lng' => (float) $lng,
            'tooltip' => [
                'title' => $post->getTitle(),
                'excerpt' => ($this->getExcerpt)($post, self::TOOLTIP_EXCERPT_WORD_COUNT),
                'url' => $post->getPermalink(),
                'directions' => [
                    'url' => $this->getDirectionsUrl((float) $lat, (float) $lng),
                    'label' => $this->wpService->__('Get directions on Google Maps', 'municipio'),
                ],
            ],
        ];
    }

    private function getDirectionsUrl(float $lat, float $lng): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination=' . $lat . ',' . $lng . '&travelmode=transit';
    }
}
