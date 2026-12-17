<?php

namespace App\Contracts;

interface GeocodingInterface
{
    /**
     * Lookup or geocode location data for a query (IP address or address string).
     *
     * City, state, country, and place id are text. Latitude and longitude are coordinates.
     *
     * @return array{
     *     city: string|null,
     *     state: string|null,
     *     country: string|null,
     *     latitude: float|null,
     *     longitude: float|null,
     *     place_id: string|null
     * }
     */
    public function lookup(string $query): array;
}
