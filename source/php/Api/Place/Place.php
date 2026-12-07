<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use JsonSerializable;

/**
 * A place shown on the map, as returned by the OSM endpoint.
 *
 * Tags and the floating call to action are only used when rendering the place as html,
 * so they are left out of its JSON.
 */
final class Place implements JsonSerializable
{
    /**
     * @param array|null $pin The map pin: lat, lng and tooltip.
     * @param array<string, string[]> $filterValues The term slugs of the place, per taxonomy.
     * @param array $placeInfo Listing items, e.g. phone numbers and websites.
     * @param array $placeActions Button arguments, e.g. booking links.
     * @param array $tags Tags component items.
     * @param array|null $floatingCallToAction The floating call to action item: wrapper and icon.
     *
     * @mago-expect lint:excessive-parameter-list
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $url,
        public readonly ?array $pin,
        public readonly array $filterValues,
        public readonly array $placeInfo,
        public readonly array $placeActions,
        public readonly array $tags,
        public readonly ?array $floatingCallToAction,
    ) {}

    /**
     * @return array{id: int, title: string, url: string, pin: array|null, filterValues: array<string, string[]>, placeInfo: array, placeActions: array}
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'url' => $this->url,
            'pin' => $this->pin,
            'filterValues' => $this->filterValues,
            'placeInfo' => $this->placeInfo,
            'placeActions' => $this->placeActions,
        ];
    }
}
