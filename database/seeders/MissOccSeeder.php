<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MissOccSeeder extends Seeder
{
    public function run(): void
    {
        $townsApiUrl     = 'https://psgc.gitlab.io/api/regions/100000000/cities-municipalities.json';
        $barangaysApiUrl = 'https://psgc.gitlab.io/api/regions/100000000/barangays.json';

        $misOccPrefix = '1042';
        $provinceName = 'Misamis Occidental';

        // ==========================================
        // PHASE 1: POPULATE MISAMIS OCCIDENTAL TOWNS
        // ==========================================
        $this->command->info('Fetching cities and municipalities for Misamis Occidental...');
        $townsResponse = Http::timeout(60)->get($townsApiUrl);

        if ($townsResponse->failed()) {
            $this->command->error('Failed to download the municipal registry.');
            return;
        }

        $rawTowns  = $townsResponse->json();
        $townCache = []; // Municipality PSGC Code -> [id, name]

        foreach ($rawTowns as $rawTown) {
            $townCode   = $rawTown['code'] ?? '';
            $codePrefix = substr($townCode, 0, 4);

            if ($codePrefix !== $misOccPrefix) {
                continue;
            }

            $townName = $this->formatLocationName($rawTown['name'] ?? '');
            $coords   = $this->geocode("{$townName}, {$provinceName}, Philippines");

            DB::table('towns')->updateOrInsert(
                [
                    'town'     => $townName,
                    'province' => $provinceName,
                ],
                [
                    'latitude'   => $coords['lat'],
                    'longitude'  => $coords['lon'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $townId = DB::table('towns')
                ->where('town', $townName)
                ->where('province', $provinceName)
                ->value('id');

            if ($townCode && $townId) {
                $townCache[$townCode] = [
                    'id'   => $townId,
                    'name' => $townName,
                ];
            }
        }

        $this->command->info('Populated ' . count($townCache) . ' towns/cities for Misamis Occidental.');

        // ==========================================
        // PHASE 2: POPULATE BARANGAYS FOR MISAMIS OCCIDENTAL
        // ==========================================
        $this->command->info('Downloading regional barangays and filtering for Misamis Occidental...');
        $barangaysResponse = Http::timeout(90)->get($barangaysApiUrl);

        if ($barangaysResponse->failed()) {
            $this->command->error('Failed to download the barangay data registry.');
            return;
        }

        $rawBarangays    = $barangaysResponse->json();
        $barangayRecords = [];
        $totalBarangays  = 0;

        foreach ($rawBarangays as $bg) {
            $barangayCode   = $bg['code'] ?? '';
            $parentTownCode = $bg['cityMunicipalityCode'] ?? $bg['municipalityCode'] ?? $bg['cityCode'] ?? '';

            if (empty($parentTownCode) && strlen($barangayCode) >= 6) {
                $parentTownCode = substr($barangayCode, 0, 6) . '000';
            }

            $townInfo = $townCache[$parentTownCode] ?? null;

            if (!$townInfo) {
                continue;
            }

            $barangayName = $this->formatLocationName($bg['name'] ?? '');
            $coords       = $this->geocode("{$barangayName}, {$townInfo['name']}, {$provinceName}, Philippines");

            $barangayRecords[] = [
                'town_id'    => $townInfo['id'],
                'barangay'   => $barangayName,
                'latitude'   => $coords['lat'],
                'longitude'  => $coords['lon'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($barangayRecords) >= 100) {
                DB::table('barangays')->insert($barangayRecords);
                $totalBarangays += count($barangayRecords);
                $barangayRecords = [];
            }
        }

        if (!empty($barangayRecords)) {
            DB::table('barangays')->insert($barangayRecords);
            $totalBarangays += count($barangayRecords);
        }

        $this->command->info("Complete! Populated " . count($townCache) . " towns/cities and {$totalBarangays} barangays.");
    }

    private function geocode(string $query): array
    {
        $cacheKey = 'geocode_' . md5(strtolower($query));

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($query) {
            // Respect public Nominatim rate limit (~1 request/second)
            sleep(1);

            try {
                $response = Http::timeout(15)
                    ->withHeaders([
                        'User-Agent' => 'LaravelMissOccSeeder/1.0',
                    ])
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q'      => $query,
                        'format' => 'json',
                        'limit'  => 1,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();

                    if (!empty($data[0]['lat']) && !empty($data[0]['lon'])) {
                        return [
                            'lat' => (float) $data[0]['lat'],
                            'lon' => (float) $data[0]['lon'],
                        ];
                    }
                }
            } catch (\Throwable $e) {
                $this->command->warn("Geocoding failed for [{$query}]: " . $e->getMessage());
            }

            return ['lat' => null, 'lon' => null];
        });
    }

    private function formatLocationName(string $name): string
    {
        return ucwords(strtolower(trim($name)));
    }
}