<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Closure;
use Municipio\PostObject\PostObjectInterface;
use WpService\Contracts\__;

/**
 * Renders a place as the html of a map list item and its modal.
 */
class PlaceHtmlRenderer
{
    /**
     * @param Closure $renderView fn(string $view, array $data): string
     */
    public function __construct(
        private Closure $renderView,
        private __ $wpService,
    ) {}

    public function render(PostObjectInterface $post, Place $place): string
    {
        return ($this->renderView)('html', [
            'place' => $post,
            'placeData' => $place,
            'filterAttributes' => $this->getFilterAttributes($place),
            'lang' => [
                'bookHere' => $this->wpService->__('Book here', 'modularity-open-street-map'),
            ],
        ]);
    }

    /**
     * The attributes the frontend filters the place by, e.g. ' osm-filter-item-category=library,books'.
     */
    private function getFilterAttributes(Place $place): string
    {
        $attributes = '';

        foreach ($place->filterValues as $taxonomy => $slugs) {
            $attributes .= ' osm-filter-item-' . $taxonomy . '=' . implode(',', $slugs);
        }

        return $attributes;
    }
}
