<?php

namespace App\Console\Commands;

use App\Models\Signee;
use App\Models\Visitor;
use App\Services\GeocodeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GeoIpGeocodeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'geoip:geocode
                            {--max-mind : Use MaxMind for coordinates instead of Geocodio}
                            {--force : Re-geocode every signee and visitor from MaxMind, replacing stored coordinates}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Geocode IP addresses in batch using MaxMind and Geocodio (or MaxMind only)';

    /**
     * Execute the console command.
     */
    public function handle(GeocodeService $geocodeService): int
    {
        if (! config('geoip.geocoding_enabled')) {
            $this->warn('Geocoding is disabled in config.');

            return 0;
        }

        $dbPath = config('geoip.maxmind.database_path');
        if (! file_exists($dbPath)) {
            $this->error('MaxMind database not found at '.$dbPath.'. Run geoip:download first.');

            return 1;
        }

        if ($this->option('force')) {
            return $this->geocodeAllFromMaxMind($geocodeService);
        }

        $this->info('Fetching records missing coordinates...');

        $signees = Signee::where(function ($query) {
            $query->whereDoesntHave('location')
                ->orWhereHas('location', function ($q) {
                    $q->whereNull('latitude')->orWhereNull('longitude');
                });
        })->get();

        $visitors = Visitor::where(function ($query) {
            $query->whereDoesntHave('location')
                ->orWhereHas('location', function ($q) {
                    $q->whereNull('latitude')->orWhereNull('longitude');
                });
        })->get();

        if ($signees->isEmpty() && $visitors->isEmpty()) {
            $this->info('No records need geocoding.');

            return 0;
        }

        $recordsToGeocode = $signees->concat($visitors);
        $this->info('Processing '.$recordsToGeocode->count().' records...');

        try {
            $geocodioService = $geocodeService->geocodio();

            $locationsToGeocode = []; // location query => array of records
            $ipToLocation = []; // ip => info from maxmind

            foreach ($recordsToGeocode as $record) {
                $ip = $record->ip_address;
                if (! $ip) {
                    continue;
                }

                $location = $geocodeService->lookup($ip);
                $city = $location['city'];
                $state = $location['state'];
                $country = $location['country'];
                $lat = $location['latitude'];
                $lng = $location['longitude'];

                if ($this->option('max-mind') && $this->hasCoordinates($lat, $lng)) {
                    $this->storeMaxMindLocation($record, $location);
                    $this->info("Geocoded $ip via MaxMind.");

                    continue;
                }

                $locationQuery = $this->placeName($city, $state, $country);

                if ($locationQuery === null) {
                    $this->warn("Skipped $ip: MaxMind can't place it, and only place names go to Geocodio.");

                    continue;
                }

                $ipToLocation[$ip] = [
                    'city' => $city,
                    'state' => $state,
                    'country' => $country,
                ];

                $locationsToGeocode[$locationQuery][] = $record;
            }

            if (empty($locationsToGeocode)) {
                $this->warn('No valid locations found for batch geocoding.');

                return 0;
            }

            $uniqueQueries = array_keys($locationsToGeocode);
            $this->info('Geocoding '.count($uniqueQueries).' unique locations/IPs via Geocodio...');

            $chunks = array_chunk($uniqueQueries, 100);

            foreach ($chunks as $chunk) {
                try {
                    /** @var array<string, mixed> $results */
                    $results = $geocodioService->batchGeocode($chunk);

                    if (isset($results['results']) && is_array($results['results'])) {
                        foreach ($results['results'] as $index => $locationResult) {
                            if (! is_array($locationResult)) {
                                continue;
                            }
                            $query = $chunk[$index] ?? null;
                            if ($query === null) {
                                continue;
                            }

                            if (! empty($locationResult['response']['results'])) {
                                $data = $locationResult['response']['results'][0];
                                $lat = $data['location']['lat'];
                                $lng = $data['location']['lng'];
                                $formattedAddress = $data['formatted_address'];

                                foreach ($locationsToGeocode[$query] as $record) {
                                    $ip = $record->ip_address;
                                    $ipInfo = (is_string($ip) && isset($ipToLocation[$ip])) ? $ipToLocation[$ip] : [];
                                    $updateData = [
                                        'latitude' => $lat,
                                        'longitude' => $lng,
                                        'city' => $ipInfo['city'] ?? $record->city,
                                        'state' => $ipInfo['state'] ?? $record->state,
                                        'country' => $ipInfo['country'] ?? $record->country,
                                    ];

                                    if ($record instanceof Signee) {
                                        $updateData['place_id'] = $formattedAddress;
                                    }

                                    $record->location()->updateOrCreate([], $updateData);
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $this->error('Geocodio batch request failed: '.$e->getMessage());
                }
            }

            $this->info('Geocoding complete.');

            return 0;
        } catch (\Exception $e) {
            $this->error('An error occurred: '.$e->getMessage());

            return 1;
        }
    }

    /**
     * Replace stored coordinates for every record that has an IP address.
     *
     * MaxMind's own latitude and longitude are written through. Geocodio is not consulted,
     * because it only covers a handful of countries and previously stored US guesses
     * under the correct city name.
     */
    private function geocodeAllFromMaxMind(GeocodeService $geocodeService): int
    {
        $updated = 0;
        $skipped = 0;

        foreach ([Signee::class, Visitor::class] as $model) {
            $model::query()
                ->whereNotNull('ip_address')
                ->where('ip_address', '!=', '')
                ->lazyById()
                ->each(function (Signee|Visitor $record) use ($geocodeService, &$updated, &$skipped): void {
                    $ip = $record->ip_address;
                    $location = $geocodeService->lookup($ip);

                    if (! $this->hasCoordinates($location['latitude'] ?? null, $location['longitude'] ?? null)) {
                        $this->warn("No MaxMind coordinates for {$ip}.");
                        $skipped++;

                        return;
                    }

                    $this->storeMaxMindLocation($record, $location);
                    $updated++;
                });
        }

        Cache::forget('guestbook_map_points_with_signees');
        Cache::forget('guestbook_map_points_without_signees');

        $this->info("Re-geocoded {$updated} records from MaxMind. Skipped {$skipped}.");

        return 0;
    }

    /**
     * The place MaxMind found for an IP, as the query Geocodio gets: a city, with its state and
     * country when known. Null when MaxMind has no city, so an IP address is never sent instead:
     * the privacy policy promises IPs stay on this server, and Geocodio can't place one anyway.
     */
    private function placeName(?string $city, ?string $state, ?string $country): ?string
    {
        if (blank($city)) {
            return null;
        }

        return implode(', ', array_filter([$city, $state, $country], fn (?string $part): bool => filled($part)));
    }

    private function hasCoordinates(mixed $latitude, mixed $longitude): bool
    {
        return is_numeric($latitude) && is_numeric($longitude);
    }

    /**
     * @param  array{
     *     city: string|null,
     *     state: string|null,
     *     country: string|null,
     *     latitude: float|null,
     *     longitude: float|null,
     *     place_id: string|null
     * }  $location
     */
    private function storeMaxMindLocation(Signee|Visitor $record, array $location): void
    {
        $record->location()->updateOrCreate([], [
            'latitude' => $location['latitude'],
            'longitude' => $location['longitude'],
            'city' => $location['city'],
            'state' => $location['state'],
            'country' => $location['country'],
            'place_id' => $location['place_id'] ?? null,
        ]);
    }
}
