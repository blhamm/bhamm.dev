<?php

namespace App\Contracts;

/**
 * @phpstan-type GeocodeResult array{
 *     city: string|null,
 *     state: string|null,
 *     country: string|null,
 *     latitude: float|null,
 *     longitude: float|null,
 *     place_id: string|null
 * }
 */
interface GeocodingInterface
{
    /**
     * Lookup or geocode location data for a query (IP address or address string).
     *
     * @return GeocodeResult
     */
    public function lookup(string $query): array;
}
