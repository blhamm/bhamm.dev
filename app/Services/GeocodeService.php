<?php

namespace App\Services;

use App\Contracts\GeocodingInterface;

class GeocodeService implements GeocodingInterface
{
    public function __construct(
        protected MaxMindGeocodingService $maxMindService,
        protected GeocodioGeocodingService $geocodioService
    ) {}

    /**
     * Lookup location data for an IP address or query.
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
    public function lookup(?string $query): array
    {
        return $this->maxMindService->lookup($query);
    }

    /**
     * Get the underlying MaxMind service.
     */
    public function maxMind(): MaxMindGeocodingService
    {
        return $this->maxMindService;
    }

    /**
     * Get the underlying Geocodio service.
     */
    public function geocodio(): GeocodioGeocodingService
    {
        return $this->geocodioService;
    }
}
