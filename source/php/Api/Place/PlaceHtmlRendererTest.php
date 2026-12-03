<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api\Place;

use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class PlaceHtmlRendererTest extends TestCase
{
    #[TestDox('renders the html view with the post, the place, its item attributes and labels')]
    public function testRendersHtmlView()
    {
        $post     = $this->createStub(PostObjectInterface::class);
        $post->method('getTitle')->willReturn('Library & "Café"');
        $place    = new Place(7, 'Library', 'https://site.example/library/', null, ['category' => ['library', 'books'], 'area' => ['center']], [], [], [], null);
        $rendered = [];

        $renderer = new PlaceHtmlRenderer(
            static function (string $view, array $data) use (&$rendered) {
                $rendered = [$view, $data];
                return '<div>html</div>';
            },
            new FakeWpService([
                '__' => static fn(string $text) => $text,
                'escAttr' => static fn(string $text) => htmlspecialchars($text, ENT_QUOTES),
            ])
        );

        static::assertSame('<div>html</div>', $renderer->render($post, $place));
        static::assertSame('html', $rendered[0]);
        static::assertSame($post, $rendered[1]['place']);
        static::assertSame($place, $rendered[1]['placeData']);
        static::assertSame(
            'data-js-filter-item osm-filter-item-category="library,books" osm-filter-item-area="center" data-js-sort-item="Library &amp; &quot;Café&quot;"',
            $rendered[1]['itemAttributes']
        );
        static::assertSame(['bookHere' => 'Book here'], $rendered[1]['lang']);
    }
}
