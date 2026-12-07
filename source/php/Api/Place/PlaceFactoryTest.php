<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Closure;
use Municipio\PostObject\CallToActionItems\CallToActionItemsResolverInterface;
use Municipio\PostObject\PostObjectInterface;
use Municipio\Schema\Schema;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class PlaceFactoryTest extends TestCase
{
    #[TestDox('creates a place with the id, title and url of the post')]
    public function testCreatesPlaceWithIdTitleAndUrl()
    {
        $place = $this->createFactory()->create($this->getPost());

        static::assertSame(7, $place->id);
        static::assertSame('Library', $place->title);
        static::assertSame('https://site.example/library/', $place->url);
    }

    #[TestDox('gives the place a pin when the post has coordinates')]
    public function testGivesPlacePinWhenPostHasCoordinates()
    {
        $place = $this->createFactory()->create($this->getPost(Schema::geoCoordinates()->latitude(56.04)->longitude(12.69)));

        static::assertSame(56.04, $place->pin['lat']);
        static::assertSame(12.69, $place->pin['lng']);
    }

    #[TestDox('gives the place its tags as a list, and the slugs of its terms per taxonomy as filter values')]
    public function testGivesPlaceTagsAndFilterValues()
    {
        $factory = $this->createFactory(getTags: static fn() => [
            3 => ['label' => 'Library', 'slug' => 'library', 'taxonomy' => 'category', 'color' => null],
            5 => ['label' => 'Books', 'slug' => 'books', 'taxonomy' => 'category', 'color' => null],
            8 => ['label' => 'Center', 'slug' => 'center', 'taxonomy' => 'area', 'color' => '#fff'],
        ]);

        $place = $factory->create($this->getPost());

        static::assertSame(['library', 'books', 'center'], array_column($place->tags, 'slug'));
        static::assertSame(['category' => ['library', 'books'], 'area' => ['center']], $place->filterValues);
    }

    #[TestDox('gives the place the info list and actions of the post')]
    public function testGivesPlaceInfoAndActions()
    {
        $factory = $this->createFactory(
            getPlaceInfo: static fn(PostObjectInterface $post) => [['label' => "phone of {$post->getId()}"]],
            getPlaceActions: static fn(PostObjectInterface $post) => [['text' => "book {$post->getId()}"]]
        );

        $place = $factory->create($this->getPost());

        static::assertSame([['label' => 'phone of 7']], $place->placeInfo);
        static::assertSame([['text' => 'book 7']], $place->placeActions);
    }

    #[TestDox('gives the place the floating call to action item only when it has both an icon and a wrapper')]
    public function testGivesPlaceFloatingCallToActionOnlyWhenComplete()
    {
        $floating = ['wrapper' => ['classList' => ['like']], 'icon' => ['icon' => 'favorite']];

        $complete   = $this->createFactory(callToActionItems: ['floating' => $floating])->create($this->getPost());
        $incomplete = $this->createFactory(callToActionItems: ['floating' => ['icon' => ['icon' => 'favorite']]])->create($this->getPost());

        static::assertSame($floating, $complete->floatingCallToAction);
        static::assertNull($incomplete->floatingCallToAction);
    }

    private function createFactory(
        ?Closure $getTags = null,
        ?Closure $getPlaceInfo = null,
        ?Closure $getPlaceActions = null,
        array $callToActionItems = []
    ): PlaceFactory {
        $callToActionItemsResolver = $this->createStub(CallToActionItemsResolverInterface::class);
        $callToActionItemsResolver->method('resolve')->willReturn($callToActionItems);

        return new PlaceFactory(
            $getTags ?? static fn() => [],
            $getPlaceInfo ?? static fn() => [],
            $getPlaceActions ?? static fn() => [],
            $callToActionItemsResolver,
            new PinFactory(new FakeWpService(['__' => static fn(string $text) => $text]), static fn() => '')
        );
    }

    private function getPost(mixed $geo = null): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getId')->willReturn(7);
        $post->method('getTitle')->willReturn('Library');
        $post->method('getPermalink')->willReturn('https://site.example/library/');
        $post->method('getSchemaProperty')->willReturnCallback(static fn(string $property) => $property === 'geo' ? $geo : null);

        return $post;
    }
}
