<?php

declare(strict_types=1);

namespace ModularityOpenStreetMap\Api;

use ModularityOpenStreetMap\Api\OsmGetPosts;
use ModularityOpenStreetMap\Api\OsmQueryArgsCreator;
use ModularityOpenStreetMap\Api\Place\PinFactory;
use ModularityOpenStreetMap\Api\Place\PlaceFactory;
use ModularityOpenStreetMap\Api\Place\PlaceHtmlRenderer;
use ModularityOpenStreetMap\Api\Settings;
use ModularityOpenStreetMap\Api\SettingsInterface;
use Municipio\Api\RestApiEndpoint;
use Municipio\Controller\SingularPlace\GetPlaceActions;
use Municipio\Controller\SingularPlace\GetPlaceInfoList;
use Municipio\Helper\AcfService;
use Municipio\Helper\Post;
use Municipio\Helper\WpService;
use Municipio\PostObject\CallToActionItems\CallToActionItemsResolver;
use Municipio\PostObject\PostObjectInterface;
use Municipio\PostsList\ViewCallableProviders\GetExcerpt;
use Municipio\PostsList\ViewCallableProviders\GetTagsComponentArguments;
use WP_REST_Request;
use WP_REST_Response;

class OsmEndpoint extends RestApiEndpoint
{
    private const ROUTE = '/(?P<postType>[a-zA-Z0-9-]+)';

    private SettingsInterface|null $settings = null;

    public function handleRegisterRestRoute(): bool
    {
        return register_rest_route(OSM_ENDPOINT, self::ROUTE, [
            'methods' => 'GET',
            'callback' => [$this, 'handleRequest'],
            'permission_callback' => '__return_true',
        ]);
    }

    public function handleRequest(WP_REST_Request $request)
    {
        $this->settings = new Settings($request->get_params());

        if (!$this->settings->getPostType()) {
            return new WP_REST_Response(null, 400);
        }

        $argsInstance = new OsmQueryArgsCreator($this->settings);
        $posts = (new OsmGetPosts($argsInstance->CreateQueryArgs(), $this->settings))->getPosts();
        $posts = array_map(Post::convertWpPostToPostObject(...), $posts);

        $placeFactory = $this->createPlaceFactory($posts, $this->settings->getPostType());

        if (!$this->settings->getHtml()) {
            return new WP_REST_Response(array_map($placeFactory->create(...), $posts), 200);
        }

        $htmlRenderer = new PlaceHtmlRenderer(open_street_map_render_blade_view(...), WpService::get());

        return new WP_REST_Response(
            array_map(static fn(PostObjectInterface $post) => $htmlRenderer->render($post, $placeFactory->create($post)), $posts),
            200,
        );
    }

    /**
     * @param PostObjectInterface[] $posts
     */
    private function createPlaceFactory(array $posts, string $postType): PlaceFactory
    {
        $wpService = WpService::get();
        $taxonomies = $wpService->getThemeMod('archive_' . $postType . '_taxonomies_to_display', []);
        $getTags = new GetTagsComponentArguments($posts, is_array($taxonomies) ? $taxonomies : [], $wpService, AcfService::get());

        return new PlaceFactory(
            \Closure::fromCallable($getTags->getCallable()),
            GetPlaceInfoList::getPlaceInfoList(...),
            GetPlaceActions::getPlaceActions(...),
            new CallToActionItemsResolver($wpService),
            new PinFactory($wpService, \Closure::fromCallable((new GetExcerpt($wpService))->getCallable())),
        );
    }
}
