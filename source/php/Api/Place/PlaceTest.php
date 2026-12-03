<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class PlaceTest extends TestCase
{
    #[TestDox('serializes to JSON with the id, title, url, pin, filter values, info and actions of the place')]
    public function testSerializesPublicFields()
    {
        $place = new Place(
            7,
            'Library',
            'https://site.example/library/',
            ['lat' => 56.04, 'lng' => 12.69],
            ['category' => ['library']],
            [['label' => '042-10 50 00']],
            [['text' => 'Book here']],
            [['label' => 'Library', 'slug' => 'library']],
            ['wrapper' => [], 'icon' => ['icon' => 'favorite']]
        );

        static::assertSame(
            [
                'id' => 7,
                'title' => 'Library',
                'url' => 'https://site.example/library/',
                'pin' => ['lat' => 56.04, 'lng' => 12.69],
                'filterValues' => ['category' => ['library']],
                'placeInfo' => [['label' => '042-10 50 00']],
                'placeActions' => [['text' => 'Book here']],
            ],
            json_decode(json_encode($place), true)
        );
    }
}
