@element([
    'classList' => [
        'modularity-openstreetmap__post-full',
        'u-display--none'
    ],
    'attributeList' => [
        'role' => 'dialog',
        'aria-hidden' => 'true',
        'aria-labelledby' => 'osm-' . $place->getId() . '-title',
        'data-js-osm-full-post' => 'osm-' . $place->getId()
    ]
])
    @include('partials.hero')
    @element([
        'classList' => [
            'o-container'
        ]
    ])
        @paper([
            'attributeList' => [
                'style' => $place->getImage(1080) !== null ? 'transform:translateY(calc(max(-50%, -50px)))' : 'margin-top: 32px'
            ],
            'classList' => ['u-padding--6']
        ])
            @element([
                'classList' => [
                    'o-layout-grid',
                    'o-layout-grid--cols-12',
                    'o-layout-grid--column-gap-8@md', 
                    'o-layout-grid--row-gap-12'
                ]
            ])
                @include('partials.content')
                @include('partials.aside')
            @endelement
        @endpaper
    @endelement
@endelement