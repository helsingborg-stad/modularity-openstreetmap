<?php

declare(strict_types=1);

namespace Municipio\PostObject {
    interface PostObjectInterface
    {
        public function getId(): int;

        public function getBlogId(): int;

        public function getPostType(): string;

        public function getTitle(): string;

        public function getPermalink(): string;

        public function getSchemaProperty(string $property): mixed;
    }
}

namespace Municipio\PostObject\CallToActionItems {
    interface CallToActionItemsResolverInterface
    {
        public function resolve(\Municipio\PostObject\PostObjectInterface $post): array;
    }
}

namespace Municipio\Schema {
    class GeoCoordinates
    {
        private array $properties = [];

        public function latitude(float $latitude): self
        {
            $this->properties['latitude'] = $latitude;

            return $this;
        }

        public function longitude(float $longitude): self
        {
            $this->properties['longitude'] = $longitude;

            return $this;
        }

        public function getProperty(string $property): mixed
        {
            return $this->properties[$property] ?? null;
        }
    }

    class Schema
    {
        public static function geoCoordinates(): GeoCoordinates
        {
            return new GeoCoordinates();
        }
    }
}
