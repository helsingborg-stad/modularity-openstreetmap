@collection__item([
    'classList' => ['modularity-openstreetmap__collection__item'],
    'containerAware' => true,
    'bordered' => true,
    'attributeList' => [
        'data-js-map-location' => $placeData->pin !== null ? json_encode(array_merge($placeData->pin, ['id' => 'osm-' . $place->getId()])) : "",
        'id' => 'osm-' . $place->getId(),
        'tabindex' => '0'
    ]
])

    @slot('floating')
        @if ($placeData->floatingCallToAction)
            @element($placeData->floatingCallToAction['wrapper'])
                @icon($placeData->floatingCallToAction['icon'])
                @endicon
            @endelement
        @endif
    @endslot
@slot('before')
    @if($thumbnail = $place->getImage(400, 225))
        @image([
            'src' => $thumbnail->getUrl(),
            'alt' => $thumbnail->getAltText() ?: $place->getTitle(),
            'classList' => ['u-width--100']
        ])
        @endimage
    @endif
@endslot
@group([
    'direction' => 'vertical',
    'classList' => ['u-width--100']
])
    @group([
        'justifyContent' => 'space-between',
        'alignItems' => 'flex-start',
        'normalizeChildren' => false
    ])
        @typography([
            'element' => 'h2',
            'variant' => 'h3',
        ])
            {!! $place->getTitle() !!}
        @endtypography
        @if(!empty($place->getIcon()))
            @element([
                'attributeList' => [
                    'style' => 'background-color: ' . $place->getIcon()->getCustomColor() ?? 'transparent' . ';',
                ],
                'classList' => [
                    'u-display--flex',
                    $place->getIcon()->getCustomColor() ? 'u-padding__x--1' : '',
                    $place->getIcon()->getCustomColor() ? 'u-padding__y--1' : '',
                    'u-rounded--full',
                    'u-detail-shadow-3'
                ]
            ])
                @icon([
                    'icon' => $place->getIcon()->getIcon(),
                    'attributeList' => [
                        'style' => 'color: white;',
                    ],
                ])
                @endicon
            @endelement
        @endif
    @endgroup
        @tags([
            'tags' => $placeData->tags,
            'classList' => ['u-padding__y--2'],
            'format' => true,
            'compress' => 3
        ])
        @endtags
    @endgroup
    @element([
        'componentElement' => 'template',
        'attributeList' => [
            'data-js-map-item-template' => '1'
        ]
    ])
        @icon([
            'icon' => $place?->getIcon()?->getIcon() ?? 'location_on',
            'size' => 'md',
            'color' => 'white',
            'attributeList' => [
                'style' => 'color: white; background-color: ' . ($place?->getIcon()?->getCustomColor() ?? 'red') . ';',
                'tabindex' => '-1'
            ],
            'classList' => ['modularity-openstreetmap__marker']
        ])
        @endicon
    @endelement
@endcollection__item