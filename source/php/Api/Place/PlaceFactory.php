<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Closure;
use Municipio\PostObject\CallToActionItems\CallToActionItemsResolverInterface;
use Municipio\PostObject\PostObjectInterface;

/**
 * Creates the places shown on the map from post objects.
 */
class PlaceFactory
{
    /**
     * @param Closure $getTags fn(PostObjectInterface $post): array Tags component items, each with a slug and taxonomy.
     * @param Closure $getPlaceInfo fn(PostObjectInterface $post): array
     * @param Closure $getPlaceActions fn(PostObjectInterface $post): array
     */
    public function __construct(
        private Closure $getTags,
        private Closure $getPlaceInfo,
        private Closure $getPlaceActions,
        private CallToActionItemsResolverInterface $callToActionItemsResolver,
        private PinFactory $pinFactory,
    ) {}

    public function create(PostObjectInterface $post): Place
    {
        $tags = array_values(($this->getTags)($post));

        return new Place(
            $post->getId(),
            $post->getTitle(),
            $post->getPermalink(),
            $this->pinFactory->create($post),
            $this->getFilterValues($tags),
            ($this->getPlaceInfo)($post),
            ($this->getPlaceActions)($post),
            $tags,
            $this->getFloatingCallToAction($post),
        );
    }

    /**
     * @return array<string, string[]>
     */
    private function getFilterValues(array $tags): array
    {
        $filterValues = [];

        foreach ($tags as $tag) {
            $filterValues[$tag['taxonomy']][] = $tag['slug'];
        }

        return $filterValues;
    }

    /**
     * The floating call to action item, when it has everything needed to render it.
     */
    private function getFloatingCallToAction(PostObjectInterface $post): ?array
    {
        $floating = $this->callToActionItemsResolver->resolve($post)['floating'] ?? null;

        if (!is_array($floating) || ($floating['icon'] ?? []) === [] || ($floating['wrapper'] ?? []) === []) {
            return null;
        }

        return $floating;
    }
}
