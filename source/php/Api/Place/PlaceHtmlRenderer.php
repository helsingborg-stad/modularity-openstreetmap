<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Closure;
use Municipio\PostObject\PostObjectInterface;
use WpService\Contracts\__;
use WpService\Contracts\EscAttr;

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
        private __&EscAttr $wpService,
    ) {}

    public function render(PostObjectInterface $post, Place $place): string
    {
        return ($this->renderView)('html', [
            'place' => $post,
            'placeData' => $place,
            'itemAttributes' => $this->getItemAttributes($post, $place),
            'lang' => [
                'bookHere' => $this->wpService->__('Book here', 'modularity-open-street-map'),
            ],
        ]);
    }

    /**
     * The escaped attributes the frontend filters and sorts the place by,
     * e.g. 'data-js-filter-item osm-filter-item-category="library,books" data-js-sort-item="Library"'.
     */
    private function getItemAttributes(PostObjectInterface $post, Place $place): string
    {
        $attributes = ['data-js-filter-item'];

        foreach ($place->filterValues as $taxonomy => $slugs) {
            $attributes[] = $this->createAttribute('osm-filter-item-' . $taxonomy, implode(',', $slugs));
        }

        $attributes[] = $this->createAttribute('data-js-sort-item', $post->getTitle());

        return implode(' ', $attributes);
    }

    private function createAttribute(string $name, string $value): string
    {
        return $this->wpService->escAttr($name) . '="' . $this->wpService->escAttr($value) . '"';
    }
}
