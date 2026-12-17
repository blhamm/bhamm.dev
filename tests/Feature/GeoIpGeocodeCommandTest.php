<?php

use App\Models\Signee;
use App\Models\Visitor;
use App\Services\GeocodeService;
use App\Services\GeocodioGeocodingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

use function Pest\Laravel\mock;

beforeEach(function () {
    $database = storage_path('framework/testing-geolite.mmdb');
    if (! is_dir(dirname($database))) {
        mkdir(dirname($database), 0755, true);
    }
    file_put_contents($database, 'test');

    config([
        'geoip.geocoding_enabled' => true,
        'geoip.maxmind.database_path' => $database,
    ]);
});

test('force re-geocodes every record from maxmind and clears the map cache', function () {
    $visitor = Visitor::create([
        'ip_address' => '203.0.113.10',
        'last_seen_at' => now(),
    ]);
    $visitor->location()->create([
        'latitude' => 39.7392,
        'longitude' => -104.9903,
        'city' => 'Madiun',
        'state' => 'JI',
        'country' => 'Indonesia',
        'place_id' => 'Madiun, JI',
    ]);

    $signee = Signee::create([
        'name' => 'Haarlem Visitor',
        'email' => 'haarlem@example.com',
        'social_auth_type' => 'github',
        'ip_address' => '203.0.113.20',
    ]);
    $signee->location()->create([
        'latitude' => 41.5868,
        'longitude' => -93.6250,
        'city' => 'Haarlem',
        'state' => 'NH',
        'country' => 'Netherlands',
        'place_id' => '123 Main St, Des Moines, IA',
    ]);

    Cache::put('guestbook_map_points_with_signees', ['stale'], now()->addMinutes(5));
    Cache::put('guestbook_map_points_without_signees', ['stale'], now()->addMinutes(5));

    $geocode = mock(GeocodeService::class);
    $geocode->shouldReceive('lookup')
        ->andReturnUsing(fn (string $ip): array => match ($ip) {
            '203.0.113.10' => [
                'city' => 'Madiun',
                'state' => 'JI',
                'country' => 'Indonesia',
                'latitude' => -7.6298,
                'longitude' => 111.5239,
                'place_id' => 'Madiun, JI',
            ],
            '203.0.113.20' => [
                'city' => 'Haarlem',
                'state' => 'NH',
                'country' => 'Netherlands',
                'latitude' => 52.3874,
                'longitude' => 4.6462,
                'place_id' => 'Haarlem, NH',
            ],
            default => [
                'city' => null,
                'state' => null,
                'country' => null,
                'latitude' => null,
                'longitude' => null,
                'place_id' => null,
            ],
        });
    $geocode->shouldNotReceive('geocodio');

    $this->artisan('geoip:geocode', ['--force' => true])->assertSuccessful();

    $visitor->refresh();
    $signee->refresh();

    expect($visitor->latitude)->toEqual(-7.6298)
        ->and($visitor->longitude)->toEqual(111.5239)
        ->and($visitor->city)->toBe('Madiun')
        ->and($visitor->country)->toBe('Indonesia')
        ->and($signee->latitude)->toEqual(52.3874)
        ->and($signee->longitude)->toEqual(4.6462)
        ->and($signee->place_id)->toBe('Haarlem, NH')
        ->and(Cache::has('guestbook_map_points_with_signees'))->toBeFalse()
        ->and(Cache::has('guestbook_map_points_without_signees'))->toBeFalse();
});

test('geocoding without force leaves records that already have coordinates', function () {
    $visitor = Visitor::create([
        'ip_address' => '203.0.113.30',
        'last_seen_at' => now(),
    ]);
    $visitor->location()->create([
        'latitude' => 39.7392,
        'longitude' => -104.9903,
        'city' => 'Madiun',
        'state' => 'JI',
        'country' => 'Indonesia',
    ]);

    $geocode = mock(GeocodeService::class);
    $geocode->shouldNotReceive('lookup');
    $geocode->shouldNotReceive('geocodio');

    $this->artisan('geoip:geocode')->assertSuccessful();

    $visitor->refresh();

    expect($visitor->latitude)->toEqual(39.7392)
        ->and($visitor->longitude)->toEqual(-104.9903)
        ->and($visitor->city)->toBe('Madiun');
});

test('force keeps the stored pin when maxmind has no coordinates', function () {
    $visitor = Visitor::create([
        'ip_address' => '203.0.113.40',
        'last_seen_at' => now(),
    ]);
    $visitor->location()->create([
        'latitude' => 45.0,
        'longitude' => -110.0,
        'city' => null,
        'state' => null,
        'country' => null,
    ]);

    $geocode = mock(GeocodeService::class);
    $geocode->shouldReceive('lookup')
        ->once()
        ->with('203.0.113.40')
        ->andReturn([
            'city' => null,
            'state' => null,
            'country' => null,
            'latitude' => null,
            'longitude' => null,
            'place_id' => null,
        ]);
    $geocode->shouldNotReceive('geocodio');

    $this->artisan('geoip:geocode', ['--force' => true])->assertSuccessful();

    $visitor->refresh();

    expect($visitor->latitude)->toEqual(45.0)
        ->and($visitor->longitude)->toEqual(-110.0);
});

test('never sends geocodio an ip address, only the place maxmind found', function () {
    $unplaceable = Visitor::create(['ip_address' => '198.51.100.7', 'last_seen_at' => now()]);
    $placeable = Visitor::create(['ip_address' => '198.51.100.8', 'last_seen_at' => now()]);

    $geocode = mock(GeocodeService::class);
    $geocode->shouldReceive('lookup')
        ->andReturnUsing(fn (string $ip): array => [
            'city' => $ip === '198.51.100.8' ? 'Haarlem' : null,
            'state' => null,
            'country' => $ip === '198.51.100.8' ? 'Netherlands' : null,
            'latitude' => null,
            'longitude' => null,
            'place_id' => null,
        ]);

    $geocodio = Mockery::mock(GeocodioGeocodingService::class);
    $geocodio->shouldReceive('batchGeocode')
        ->once()
        ->withArgs(function (array $queries): bool {
            expect($queries)->toBe(['Haarlem, Netherlands'])
                ->and(collect($queries)->filter(fn (string $query): bool => filter_var($query, FILTER_VALIDATE_IP) !== false))->toBeEmpty();

            return true;
        })
        ->andReturn(['results' => [[
            'query' => 'Haarlem, Netherlands',
            'response' => ['results' => [[
                'location' => ['lat' => 52.3874, 'lng' => 4.6462],
                'formatted_address' => 'Haarlem, Netherlands',
            ]]],
        ]]]);
    $geocode->shouldReceive('geocodio')->andReturn($geocodio);

    $this->artisan('geoip:geocode', ['--max-mind' => true])->assertSuccessful();

    expect($placeable->refresh()->latitude)->toEqual(52.3874)
        ->and($unplaceable->refresh()->latitude)->toBeNull();
});

test('skips geocodio entirely when maxmind can place none of the records', function () {
    Visitor::create(['ip_address' => '198.51.100.9', 'last_seen_at' => now()]);

    $geocode = mock(GeocodeService::class);
    $geocode->shouldReceive('lookup')->andReturn([
        'city' => null, 'state' => null, 'country' => null,
        'latitude' => null, 'longitude' => null, 'place_id' => null,
    ]);

    $geocodio = Mockery::mock(GeocodioGeocodingService::class);
    $geocodio->shouldNotReceive('batchGeocode');
    $geocode->shouldReceive('geocodio')->andReturn($geocodio);

    $this->artisan('geoip:geocode', ['--max-mind' => true])->assertSuccessful();
});

test('the scheduler backfills with maxmind only', function () {
    $commands = collect(Schedule::events())
        ->map(fn ($event) => (string) $event->command)
        ->filter(fn (string $command) => str_contains($command, 'geoip:geocode'))
        ->values();

    expect($commands)->toHaveCount(1)
        ->and($commands[0])->toContain('--max-mind');
});
