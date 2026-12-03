<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Municipio\PostObject\PostObjectInterface;
use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class PinFactoryTest extends TestCase
{
    #[TestDox('creates a pin at the coordinates of the place, with a tooltip and directions')]
    public function testCreatesPinAtCoordinatesOfPlace()
    {
        $pin = $this->createFactory()->create($this->getPost(Schema::geoCoordinates()->latitude(56.04)->longitude(12.69)));

        static::assertSame(
            [
                'lat' => 56.04,
                'lng' => 12.69,
                'tooltip' => [
                    'title' => 'Library',
                    'excerpt' => 'Excerpt of 7 in 20 words',
                    'url' => 'https://site.example/library/',
                    'directions' => [
                        'url' => 'https://www.google.com/maps/dir/?api=1&destination=56.04,12.69&travelmode=transit',
                        'label' => 'Get directions on Google Maps',
                    ],
                ],
            ],
            $pin
        );
    }

    #[TestDox('puts the excerpt of the place, trimmed to 20 words, in the tooltip')]
    public function testPutsTrimmedExcerptInTooltip()
    {
        $pin = $this->createFactory()->create($this->getPost(Schema::geoCoordinates()->latitude(56.04)->longitude(12.69)));

        static::assertSame('Excerpt of 7 in 20 words', $pin['tooltip']['excerpt']);
    }

    #[TestDox('creates no pin when the place has no coordinates')]
    public function testCreatesNoPinWithoutCoordinates()
    {
        static::assertNull($this->createFactory()->create($this->getPost(null)));
    }

    #[TestDox('creates no pin when the coordinates lack a latitude or longitude')]
    public function testCreatesNoPinWithoutLatitudeOrLongitude()
    {
        static::assertNull($this->createFactory()->create($this->getPost(Schema::geoCoordinates()->latitude(56.04))));
        static::assertNull($this->createFactory()->create($this->getPost(Schema::geoCoordinates()->longitude(12.69))));
    }

    private function createFactory(): PinFactory
    {
        return new PinFactory(
            new FakeWpService(['__' => static fn(string $text) => $text]),
            static fn(PostObjectInterface $post, int $nbrOfWords) => "Excerpt of {$post->getId()} in {$nbrOfWords} words"
        );
    }

    private function getPost(mixed $geo): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getSchemaProperty')->willReturnCallback(static fn(string $property) => $property === 'geo' ? $geo : null);
        $post->method('getId')->willReturn(7);
        $post->method('getTitle')->willReturn('Library');
        $post->method('getPermalink')->willReturn('https://site.example/library/');

        return $post;
    }
}
