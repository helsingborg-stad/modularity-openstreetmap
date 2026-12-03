@element([
    'componentElement' => 'article',
    'classList' => [
        'o-layout-grid--col-span-8@md',
        'o-layout-grid--col-span-12',
        'o-layout-grid',
        'o-layout-grid--gap-6',
        'o-layout-grid--grid-auto-rows-min-content',
        'o-layout-grid--order-2@md',
        'o-layout-grid--order-1'
    ]
])
    @group([
        'justifyContent'=> 'space-between',
    ])
        @typography([
            'element' => 'h2',
            'variant' => 'h1',
            'id' => 'osm-' . $place->getId() . '-title',
        ])
            {!! $place->getTitle() !!}
        @endtypography
        @if ($placeData->floatingCallToAction)
            @element($placeData->floatingCallToAction['wrapper'])
                @icon($placeData->floatingCallToAction['icon'])
                @endicon
            @endelement
        @endif
    @endgroup
    @typography([])
        {!! $place->getContent() !!}
    @endtypography
@endelement