<?php

declare(strict_types=1);

namespace Tald\Directory\Data;

/**
 * Freight corridors & city directory index.
 * Preserves all 17 legacy Tennessee cities (never 404ing on unbuilt pages)
 * while supporting US freight hubs and future US-Canada cross-border corridors.
 */
final class Locations
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        $raw = [
            // Tennessee (Primary v1 launch market — all 17 legacy cities preserved)
            [
                'id'             => 'nashville-tn',
                'label'          => 'Nashville, TN',
                'city'           => 'Nashville',
                'region'         => 'TN',
                'country'        => 'US',
                'lat'            => 36.1627,
                'lng'            => -86.7816,
                'corridor'       => 'I-40 / I-65 / I-24 Freight Triangle',
                'postalPrefixes' => ['372', '370', '371'],
                'aliases'        => ['tennessee', 'middle tennessee', 'davidson county', 'i-40', 'i-65', 'i-24'],
                'pageSlug'       => 'nashville-truck-accident-lawyers',
                'quickChip'      => true,
            ],
            [
                'id'             => 'memphis-tn',
                'label'          => 'Memphis, TN',
                'city'           => 'Memphis',
                'region'         => 'TN',
                'country'        => 'US',
                'lat'            => 35.1495,
                'lng'            => -90.0490,
                'corridor'       => 'I-40 / I-55 Mid-South Logistics Hub',
                'postalPrefixes' => ['381', '380'],
                'aliases'        => ['tennessee', 'shelby county', 'west tennessee', 'i-55', 'fedex hub'],
                'pageSlug'       => 'memphis-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'knoxville-tn',
                'label'          => 'Knoxville, TN',
                'city'           => 'Knoxville',
                'region'         => 'TN',
                'country'        => 'US',
                'lat'            => 35.9606,
                'lng'            => -83.9207,
                'corridor'       => 'I-40 / I-75 East Tennessee Junction',
                'postalPrefixes' => ['379', '377', '378'],
                'aliases'        => ['tennessee', 'east tennessee', 'knox county', 'i-75'],
                'pageSlug'       => 'knoxville-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'chattanooga-tn',
                'label'          => 'Chattanooga, TN',
                'city'           => 'Chattanooga',
                'region'         => 'TN',
                'country'        => 'US',
                'lat'            => 35.0456,
                'lng'            => -85.3097,
                'corridor'       => 'I-75 / I-24 Freight Corridor',
                'postalPrefixes' => ['374', '373'],
                'aliases'        => ['tennessee', 'hamilton county', 'i-24', 'i-75'],
                'pageSlug'       => 'chattanooga-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'clarksville-tn',
                'label'          => 'Clarksville, TN',
                'city'           => 'Clarksville',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-24 Northwest Tennessee Corridor',
                'postalPrefixes' => ['3704'],
                'aliases'        => ['tennessee', 'montgomery county', 'fort campbell'],
                'pageSlug'       => 'clarksville-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'murfreesboro-tn',
                'label'          => 'Murfreesboro, TN',
                'city'           => 'Murfreesboro',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-24 / I-840 Middle Tennessee Freight Ring',
                'postalPrefixes' => ['3712', '3713'],
                'aliases'        => ['tennessee', 'rutherford county', 'i-840'],
                'pageSlug'       => 'murfreesboro-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'franklin-tn',
                'label'          => 'Franklin, TN',
                'city'           => 'Franklin',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-65 South Williamson Corridor',
                'postalPrefixes' => ['3706'],
                'aliases'        => ['tennessee', 'williamson county', 'brentwood'],
                'pageSlug'       => 'franklin-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'johnson-city-tn',
                'label'          => 'Johnson City, TN',
                'city'           => 'Johnson City',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-26 / I-81 Tri-Cities Freight Route',
                'postalPrefixes' => ['3760', '3761'],
                'aliases'        => ['tennessee', 'tri-cities', 'i-26', 'i-81'],
                'pageSlug'       => 'johnson-city-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'jackson-tn',
                'label'          => 'Jackson, TN',
                'city'           => 'Jackson',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-40 West Tennessee Corridor',
                'postalPrefixes' => ['3830'],
                'aliases'        => ['tennessee', 'madison county'],
                'pageSlug'       => 'jackson-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'bartlett-tn',
                'label'          => 'Bartlett, TN',
                'city'           => 'Bartlett',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-40 / Hwy 70 Memphis Metro',
                'postalPrefixes' => ['3813'],
                'aliases'        => ['tennessee', 'shelby county'],
                'pageSlug'       => 'bartlett-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'hendersonville-tn',
                'label'          => 'Hendersonville, TN',
                'city'           => 'Hendersonville',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-65 / Vietnam Veterans Blvd',
                'postalPrefixes' => ['3707'],
                'aliases'        => ['tennessee', 'sumner county'],
                'pageSlug'       => 'hendersonville-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'kingsport-tn',
                'label'          => 'Kingsport, TN',
                'city'           => 'Kingsport',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-26 / I-81 Appalachian Corridor',
                'postalPrefixes' => ['3766'],
                'aliases'        => ['tennessee', 'sullivan county'],
                'pageSlug'       => 'kingsport-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'smyrna-tn',
                'label'          => 'Smyrna, TN',
                'city'           => 'Smyrna',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-24 Logistics & Assembly Corridor',
                'postalPrefixes' => ['3716'],
                'aliases'        => ['tennessee', 'rutherford county'],
                'pageSlug'       => 'smyrna-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'germantown-tn',
                'label'          => 'Germantown, TN',
                'city'           => 'Germantown',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'Hwy 385 / Memphis Metro Corridor',
                'postalPrefixes' => ['38138', '38139'],
                'aliases'        => ['tennessee', 'shelby county'],
                'pageSlug'       => 'germantown-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'collierville-tn',
                'label'          => 'Collierville, TN',
                'city'           => 'Collierville',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'Hwy 385 / I-269 Freight Bypass',
                'postalPrefixes' => ['38017'],
                'aliases'        => ['tennessee', 'shelby county'],
                'pageSlug'       => 'collierville-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'cleveland-tn',
                'label'          => 'Cleveland, TN',
                'city'           => 'Cleveland',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-75 Bradley County Corridor',
                'postalPrefixes' => ['3731', '3732'],
                'aliases'        => ['tennessee', 'bradley county'],
                'pageSlug'       => 'cleveland-tn-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'bristol-tn',
                'label'          => 'Bristol, TN',
                'city'           => 'Bristol',
                'region'         => 'TN',
                'country'        => 'US',
                'corridor'       => 'I-81 Tennessee–Virginia Border',
                'postalPrefixes' => ['3762'],
                'aliases'        => ['tennessee', 'virginia border', 'i-81'],
                'pageSlug'       => 'bristol-truck-accident-lawyers',
                'quickChip'      => false,
            ],

            // Phase 2 US Expansion Corridors (active intake routing; links activate automatically when page is published)
            [
                'id'             => 'dallas-tx',
                'label'          => 'Dallas–Fort Worth, TX',
                'city'           => 'Dallas',
                'region'         => 'TX',
                'country'        => 'US',
                'lat'            => 32.7767,
                'lng'            => -96.7970,
                'corridor'       => 'I-20 / I-35E / I-45 Junction',
                'postalPrefixes' => ['752', '750', '751', '760', '761'],
                'aliases'        => ['texas', 'dfw', 'fort worth', 'arlington', 'i-35'],
                'pageSlug'       => 'dallas-truck-accident-lawyers',
                'quickChip'      => true,
            ],
            [
                'id'             => 'atlanta-ga',
                'label'          => 'Atlanta, GA',
                'city'           => 'Atlanta',
                'region'         => 'GA',
                'country'        => 'US',
                'lat'            => 33.7490,
                'lng'            => -84.3880,
                'corridor'       => 'I-75 / I-85 / I-285 Perimeter',
                'postalPrefixes' => ['303', '300', '301', '302'],
                'aliases'        => ['georgia', 'i-285', 'i-75', 'fulton'],
                'pageSlug'       => 'atlanta-truck-accident-lawyers',
                'quickChip'      => true,
            ],
            [
                'id'             => 'houston-tx',
                'label'          => 'Houston, TX',
                'city'           => 'Houston',
                'region'         => 'TX',
                'country'        => 'US',
                'lat'            => 29.7604,
                'lng'            => -95.3698,
                'corridor'       => 'I-10 / I-45 / Port of Houston Freight',
                'postalPrefixes' => ['770', '773', '774', '775'],
                'aliases'        => ['texas', 'i-10', 'i-45', 'port of houston', 'harris county'],
                'pageSlug'       => 'houston-truck-accident-lawyers',
                'quickChip'      => true,
            ],
            [
                'id'             => 'midland-odessa-tx',
                'label'          => 'Midland–Odessa, TX',
                'city'           => 'Midland–Odessa',
                'region'         => 'TX',
                'country'        => 'US',
                'lat'            => 31.9973,
                'lng'            => -102.0779,
                'corridor'       => 'I-20 / US-285 Permian Basin Oilfield Corridor',
                'postalPrefixes' => ['797'],
                'aliases'        => ['texas', 'permian basin', 'odessa', 'midland', 'us-285', 'oilfield', 'west texas'],
                'pageSlug'       => 'midland-odessa-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'laredo-tx',
                'label'          => 'Laredo, TX',
                'city'           => 'Laredo',
                'region'         => 'TX',
                'country'        => 'US',
                'lat'            => 27.5306,
                'lng'            => -99.4803,
                'corridor'       => 'I-35 / World Trade Bridge Cross-Border Hub',
                'postalPrefixes' => ['7804'],
                'aliases'        => ['texas', 'webb county', 'i-35', 'border', 'world trade bridge', 'south texas'],
                'pageSlug'       => 'laredo-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'el-paso-tx',
                'label'          => 'El Paso, TX',
                'city'           => 'El Paso',
                'region'         => 'TX',
                'country'        => 'US',
                'lat'            => 31.7619,
                'lng'            => -106.4850,
                'corridor'       => 'I-10 / US-54 / Loop 375 / Ysleta–Zaragoza Cross-Border Freight Corridor',
                'postalPrefixes' => ['799', '798'],
                'aliases'        => ['texas', 'west texas', 'el paso county', 'ysleta', 'zaragoza', 'i-10', 'us-54', 'border'],
                'pageSlug'       => 'el-paso-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'savannah-ga',
                'label'          => 'Savannah, GA',
                'city'           => 'Savannah',
                'region'         => 'GA',
                'country'        => 'US',
                'lat'            => 32.0809,
                'lng'            => -81.0912,
                'corridor'       => 'I-95 / I-16 / Port of Savannah Drayage',
                'postalPrefixes' => ['314'],
                'aliases'        => ['georgia', 'port of savannah', 'chatham county', 'i-16', 'i-95', 'coastal georgia'],
                'pageSlug'       => 'savannah-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'jacksonville-fl',
                'label'          => 'Jacksonville, FL',
                'city'           => 'Jacksonville',
                'region'         => 'FL',
                'country'        => 'US',
                'lat'            => 30.3322,
                'lng'            => -81.6557,
                'corridor'       => 'I-95 / I-10 / JAXPORT Freight Corridor',
                'postalPrefixes' => ['322'],
                'aliases'        => ['florida', 'jaxport', 'duval county', 'i-95', 'i-10', 'north florida'],
                'pageSlug'       => 'jacksonville-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'miami-fl',
                'label'          => 'Miami, FL',
                'city'           => 'Miami',
                'region'         => 'FL',
                'country'        => 'US',
                'lat'            => 25.7617,
                'lng'            => -80.1918,
                'corridor'       => 'I-95 / I-75 / PortMiami Freight Corridor',
                'postalPrefixes' => ['331', '330', '332'],
                'aliases'        => ['florida', 'miami-dade', 'coral gables', 'fort lauderdale', 'portmiami', 'south florida'],
                'pageSlug'       => 'miami-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'tampa-fl',
                'label'          => 'Tampa, FL',
                'city'           => 'Tampa',
                'region'         => 'FL',
                'country'        => 'US',
                'lat'            => 27.9506,
                'lng'            => -82.4572,
                'corridor'       => 'I-4 / I-75 / Port Tampa Bay Freight Corridor',
                'postalPrefixes' => ['336', '335', '337', '338'],
                'aliases'        => ['florida', 'tampa bay', 'i-4', 'lakeland', 'st petersburg', 'hillsborough'],
                'pageSlug'       => 'tampa-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'orlando-fl',
                'label'          => 'Orlando, FL',
                'city'           => 'Orlando',
                'region'         => 'FL',
                'country'        => 'US',
                'lat'            => 28.5383,
                'lng'            => -81.3792,
                'corridor'       => 'I-4 / Florida’s Turnpike / SR-528 Central FL Corridor',
                'postalPrefixes' => ['328', '327', '347'],
                'aliases'        => ['florida', 'central florida', 'orange county', 'kissimmee', 'i-4', 'turnpike'],
                'pageSlug'       => 'orlando-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'chicago-il',
                'label'          => 'Chicago, IL',
                'city'           => 'Chicago',
                'region'         => 'IL',
                'country'        => 'US',
                'lat'            => 41.8781,
                'lng'            => -87.6298,
                'corridor'       => 'I-80 / I-90 / I-94 / I-55 Midwest Hub',
                'postalPrefixes' => ['606', '600', '601', '604', '605'],
                'aliases'        => ['illinois', 'cook county', 'midwest', 'i-94', 'i-80', 'i-90', 'i-55'],
                'pageSlug'       => 'chicago-truck-accident-lawyers',
                'quickChip'      => true,
            ],
            [
                'id'             => 'los-angeles-ca',
                'label'          => 'Los Angeles & Inland Empire, CA',
                'city'           => 'Los Angeles',
                'region'         => 'CA',
                'country'        => 'US',
                'lat'            => 34.0522,
                'lng'            => -118.2437,
                'corridor'       => 'I-710 / I-10 / I-15 / Ports of LA & Long Beach',
                'postalPrefixes' => ['900', '902', '908', '917', '923', '925'],
                'aliases'        => ['california', 'inland empire', 'riverside', 'san bernardino', 'long beach', 'i-710', 'i-10', 'i-15', 'socal'],
                'pageSlug'       => 'los-angeles-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'san-francisco-ca',
                'label'          => 'San Francisco Bay Area & Oakland, CA',
                'city'           => 'San Francisco',
                'region'         => 'CA',
                'country'        => 'US',
                'lat'            => 37.7749,
                'lng'            => -122.4194,
                'corridor'       => 'I-80 / I-580 / I-880 / Port of Oakland',
                'postalPrefixes' => ['941', '946', '940', '945', '951'],
                'aliases'        => ['california', 'bay area', 'oakland', 'san jose', 'east bay', 'i-80', 'i-880', 'i-580', 'norcal'],
                'pageSlug'       => 'san-francisco-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'san-diego-ca',
                'label'          => 'San Diego, CA',
                'city'           => 'San Diego',
                'region'         => 'CA',
                'country'        => 'US',
                'lat'            => 32.7157,
                'lng'            => -117.1611,
                'corridor'       => 'I-5 / I-8 / I-15 / SR-905 Otay Mesa Border',
                'postalPrefixes' => ['921', '920', '919'],
                'aliases'        => ['california', 'otay mesa', 'chula vista', 'carlsbad', 'i-5', 'i-8', 'i-15', 'sr-905'],
                'pageSlug'       => 'san-diego-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'fresno-ca',
                'label'          => 'Fresno & Central Valley, CA',
                'city'           => 'Fresno',
                'region'         => 'CA',
                'country'        => 'US',
                'lat'            => 36.7378,
                'lng'            => -119.7871,
                'corridor'       => 'CA-99 / I-5 Central Valley Freight Spine',
                'postalPrefixes' => ['937', '936', '933', '932'],
                'aliases'        => ['california', 'central valley', 'bakersfield', 'san joaquin', 'ca-99', 'hwy 99', 'i-5'],
                'pageSlug'       => 'fresno-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'seattle-wa',
                'label'          => 'Seattle, WA',
                'city'           => 'Seattle',
                'region'         => 'WA',
                'country'        => 'US',
                'lat'            => 47.6062,
                'lng'            => -122.3321,
                'corridor'       => 'I-5 / I-90 / SR-99 / Port of Seattle–Tacoma Freight Corridor',
                'postalPrefixes' => ['981', '980', '984', '982'],
                'aliases'        => ['washington', 'king county', 'tacoma', 'bellevue', 'puget sound', 'port of seattle', 'port of tacoma', 'i-5', 'i-90', 'sr-99', 'blaine'],
                'pageSlug'       => 'seattle-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'philadelphia-pa',
                'label'          => 'Philadelphia & Eastern PA',
                'city'           => 'Philadelphia',
                'region'         => 'PA',
                'country'        => 'US',
                'lat'            => 39.9526,
                'lng'            => -75.1652,
                'corridor'       => 'I-95 / I-76 / I-78 / I-81 Northeast Freight',
                'postalPrefixes' => ['191', '190', '181', '185'],
                'aliases'        => ['pennsylvania', 'allentown', 'lehigh valley', 'scranton', 'i-81', 'i-78', 'i-95', 'i-76'],
                'pageSlug'       => 'philadelphia-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'pittsburgh-pa',
                'label'          => 'Pittsburgh, PA',
                'city'           => 'Pittsburgh',
                'region'         => 'PA',
                'country'        => 'US',
                'lat'            => 40.4406,
                'lng'            => -79.9959,
                'corridor'       => 'I-76 PA Turnpike / I-79 / I-376 Western PA Freight',
                'postalPrefixes' => ['152', '151', '150'],
                'aliases'        => ['pennsylvania', 'allegheny', 'western pa', 'i-79', 'i-76', 'pa turnpike'],
                'pageSlug'       => 'pittsburgh-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'harrisburg-pa',
                'label'          => 'Harrisburg & Carlisle (I-81), PA',
                'city'           => 'Harrisburg',
                'region'         => 'PA',
                'country'        => 'US',
                'lat'            => 40.2732,
                'lng'            => -76.8867,
                'corridor'       => 'I-81 / I-76 PA Turnpike / I-83 Central PA Logistics',
                'postalPrefixes' => ['171', '170', '173', '174'],
                'aliases'        => ['pennsylvania', 'carlisle', 'mechanicsburg', 'york', 'lancaster', 'i-81', 'i-83', 'central pa'],
                'pageSlug'       => 'harrisburg-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'phoenix-az',
                'label'          => 'Phoenix, AZ',
                'city'           => 'Phoenix',
                'region'         => 'AZ',
                'country'        => 'US',
                'lat'            => 33.4484,
                'lng'            => -112.0740,
                'corridor'       => 'I-10 / I-17 / Loop 101 / Loop 202 Southwest Hub',
                'postalPrefixes' => ['850', '852', '853'],
                'aliases'        => ['arizona', 'maricopa', 'mesa', 'scottsdale', 'tempe', 'glendale', 'i-10', 'i-17'],
                'pageSlug'       => 'phoenix-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'charlotte-nc',
                'label'          => 'Charlotte, NC',
                'city'           => 'Charlotte',
                'region'         => 'NC',
                'country'        => 'US',
                'lat'            => 35.2271,
                'lng'            => -80.8431,
                'corridor'       => 'I-85 / I-77 / I-485 Carolinas Freight Hub',
                'postalPrefixes' => ['282', '280', '281'],
                'aliases'        => ['north carolina', 'mecklenburg', 'gastonia', 'concord', 'i-85', 'i-77', 'i-485'],
                'pageSlug'       => 'charlotte-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'indianapolis-in',
                'label'          => 'Indianapolis, IN',
                'city'           => 'Indianapolis',
                'region'         => 'IN',
                'country'        => 'US',
                'lat'            => 39.7684,
                'lng'            => -86.1581,
                'corridor'       => 'I-70 / I-65 / I-465 Crossroads of America Hub',
                'postalPrefixes' => ['462', '460', '461'],
                'aliases'        => ['indiana', 'indy', 'marion county', 'carmel', 'i-70', 'i-65', 'i-465'],
                'pageSlug'       => 'indianapolis-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'columbus-oh',
                'label'          => 'Columbus, OH',
                'city'           => 'Columbus',
                'region'         => 'OH',
                'country'        => 'US',
                'lat'            => 39.9612,
                'lng'            => -82.9988,
                'corridor'       => 'I-70 / I-71 / I-270 / Rickenbacker Freight Hub',
                'postalPrefixes' => ['432', '430', '431'],
                'aliases'        => ['ohio', 'franklin county', 'dublin', 'rickenbacker', 'i-70', 'i-71', 'i-270'],
                'pageSlug'       => 'columbus-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'cleveland-oh',
                'label'          => 'Cleveland, OH',
                'city'           => 'Cleveland',
                'region'         => 'OH',
                'country'        => 'US',
                'lat'            => 41.4993,
                'lng'            => -81.6944,
                'corridor'       => 'I-80 Ohio Turnpike / I-90 / I-77 Great Lakes Hub',
                'postalPrefixes' => ['441', '440', '442'],
                'aliases'        => ['ohio', 'cuyahoga', 'akron', 'ohio turnpike', 'i-80', 'i-90', 'i-77'],
                'pageSlug'       => 'cleveland-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'cincinnati-oh',
                'label'          => 'Cincinnati, OH',
                'city'           => 'Cincinnati',
                'region'         => 'OH',
                'country'        => 'US',
                'lat'            => 39.1031,
                'lng'            => -84.5120,
                'corridor'       => 'I-75 / I-71 / I-275 / Brent Spence Bridge Freight Hub',
                'postalPrefixes' => ['452', '450', '451'],
                'aliases'        => ['ohio', 'hamilton county', 'northern kentucky', 'covington', 'i-75', 'i-71', 'brent spence'],
                'pageSlug'       => 'cincinnati-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'detroit-mi',
                'label'          => 'Detroit, MI',
                'city'           => 'Detroit',
                'region'         => 'MI',
                'country'        => 'US',
                'lat'            => 42.3314,
                'lng'            => -83.0458,
                'corridor'       => 'I-75 / I-94 / Ambassador Bridge Cross-Border Hub',
                'postalPrefixes' => ['482', '480', '481', '483'],
                'aliases'        => ['michigan', 'metro detroit', 'southfield', 'windsor', 'ambassador bridge', 'i-75', 'i-94'],
                'pageSlug'       => 'detroit-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'new-york-ny',
                'label'          => 'New York City, NY',
                'city'           => 'New York',
                'region'         => 'NY',
                'country'        => 'US',
                'lat'            => 40.7128,
                'lng'            => -74.0060,
                'corridor'       => 'I-95 Cross Bronx / I-278 BQE / Hunts Point & Port of NY',
                'postalPrefixes' => ['100', '101', '104', '111', '112', '113', '103'],
                'aliases'        => ['nyc', 'manhattan', 'brooklyn', 'bronx', 'queens', 'staten island', 'bqe', 'cross bronx', 'i-95'],
                'pageSlug'       => 'new-york-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'buffalo-ny',
                'label'          => 'Buffalo, NY',
                'city'           => 'Buffalo',
                'region'         => 'NY',
                'country'        => 'US',
                'lat'            => 42.8864,
                'lng'            => -78.8784,
                'corridor'       => 'I-90 NYS Thruway / I-190 / Peace Bridge US–Canada Corridor',
                'postalPrefixes' => ['142', '140', '141', '143'],
                'aliases'        => ['new york', 'western ny', 'erie county', 'niagara falls', 'peace bridge', 'i-90', 'i-190'],
                'pageSlug'       => 'buffalo-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'newark-nj',
                'label'          => 'Newark & NJ Turnpike, NJ',
                'city'           => 'Newark',
                'region'         => 'NJ',
                'country'        => 'US',
                'lat'            => 40.7357,
                'lng'            => -74.1724,
                'corridor'       => 'I-95 NJ Turnpike / I-78 / I-80 / Port Newark–Elizabeth',
                'postalPrefixes' => ['071', '070', '072', '073', '076', '088'],
                'aliases'        => ['new jersey', 'jersey city', 'elizabeth', 'edison', 'nj turnpike', 'port newark', 'i-95', 'i-78', 'i-80'],
                'pageSlug'       => 'newark-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'new-orleans-la',
                'label'          => 'New Orleans, LA',
                'city'           => 'New Orleans',
                'region'         => 'LA',
                'country'        => 'US',
                'lat'            => 29.9511,
                'lng'            => -90.0715,
                'corridor'       => 'I-10 / I-12 / US-90 / Port of New Orleans & Port of South Louisiana Corridor',
                'postalPrefixes' => ['701', '700'],
                'aliases'        => ['louisiana', 'nola', 'orleans parish', 'metairie', 'kenner', 'port of new orleans', 'port of south louisiana', 'i-10', 'i-12'],
                'pageSlug'       => 'new-orleans-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'louisville-ky',
                'label'          => 'Louisville, KY',
                'city'           => 'Louisville',
                'region'         => 'KY',
                'country'        => 'US',
                'lat'            => 38.2527,
                'lng'            => -85.7585,
                'corridor'       => 'I-65 / I-64 / I-71 / I-265 & UPS Worldport Freight Hub',
                'postalPrefixes' => ['402', '400', '401'],
                'aliases'        => ['kentucky', 'jefferson county', 'kentuckiana', 'ups worldport', 'i-65', 'i-64', 'i-71', 'i-265'],
                'pageSlug'       => 'louisville-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'st-louis-mo',
                'label'          => 'St. Louis, MO',
                'city'           => 'St. Louis',
                'region'         => 'MO',
                'country'        => 'US',
                'lat'            => 38.6270,
                'lng'            => -90.1994,
                'corridor'       => 'I-70 / I-55 / I-44 / I-64 Mississippi River Freight Hub',
                'postalPrefixes' => ['631', '630', '633'],
                'aliases'        => ['missouri', 'saint louis', 'stl', 'metro east', 'clayton', 'i-70', 'i-55', 'i-44', 'i-64'],
                'pageSlug'       => 'st-louis-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'kansas-city-mo',
                'label'          => 'Kansas City, MO',
                'city'           => 'Kansas City',
                'region'         => 'MO',
                'country'        => 'US',
                'lat'            => 39.0997,
                'lng'            => -94.5786,
                'corridor'       => 'I-70 / I-35 / I-29 / I-435 Crossroads Intermodal Freight Hub',
                'postalPrefixes' => ['641', '640', '661', '662'],
                'aliases'        => ['missouri', 'kc', 'kcmo', 'overland park', 'leawood', 'independence', 'i-70', 'i-35', 'i-29', 'i-435'],
                'pageSlug'       => 'kansas-city-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'denver-co',
                'label'          => 'Denver, CO',
                'city'           => 'Denver',
                'region'         => 'CO',
                'country'        => 'US',
                'lat'            => 39.7392,
                'lng'            => -104.9903,
                'corridor'       => 'I-70 Mountain Corridor / I-25 Front Range / I-76 Freight Hub',
                'postalPrefixes' => ['802', '800', '801'],
                'aliases'        => ['colorado', 'front range', 'aurora', 'englewood', 'lakewood', 'i-70', 'i-25', 'i-76'],
                'pageSlug'       => 'denver-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'salt-lake-city-ut',
                'label'          => 'Salt Lake City, UT',
                'city'           => 'Salt Lake City',
                'region'         => 'UT',
                'country'        => 'US',
                'lat'            => 40.7608,
                'lng'            => -111.8910,
                'corridor'       => 'I-15 / I-80 / I-215 Crossroads of the West Intermodal Freight Hub',
                'postalPrefixes' => ['841', '840'],
                'aliases'        => ['utah', 'slc', 'wasatch front', 'west valley', 'south jordan', 'i-15', 'i-80', 'i-215'],
                'pageSlug'       => 'salt-lake-city-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'portland-or',
                'label'          => 'Portland, OR',
                'city'           => 'Portland',
                'region'         => 'OR',
                'country'        => 'US',
                'lat'            => 45.5152,
                'lng'            => -122.6784,
                'corridor'       => 'I-5 / I-84 / I-205 / Port of Portland Columbia River Freight Hub',
                'postalPrefixes' => ['972', '970', '971'],
                'aliases'        => ['oregon', 'pdx', 'multnomah', 'beaverton', 'lake oswego', 'port of portland', 'i-5', 'i-84', 'i-205'],
                'pageSlug'       => 'portland-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'baltimore-md',
                'label'          => 'Baltimore, MD',
                'city'           => 'Baltimore',
                'region'         => 'MD',
                'country'        => 'US',
                'lat'            => 39.2904,
                'lng'            => -76.6122,
                'corridor'       => 'I-95 / I-695 Beltway / I-83 / Port of Baltimore Drayage Corridor',
                'postalPrefixes' => ['212', '210', '211'],
                'aliases'        => ['maryland', 'charm city', 'port of baltimore', 'i-95', 'i-695', 'i-83', 'pikesville', 'towson'],
                'pageSlug'       => 'baltimore-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'boston-ma',
                'label'          => 'Boston, MA',
                'city'           => 'Boston',
                'region'         => 'MA',
                'country'        => 'US',
                'lat'            => 42.3601,
                'lng'            => -71.0589,
                'corridor'       => 'I-90 Mass Pike / I-93 / I-95 Route 128 & Port of Boston Freight Hub',
                'postalPrefixes' => ['021', '022', '024'],
                'aliases'        => ['massachusetts', 'mass pike', 'new england', 'cambridge', 'quincy', 'i-90', 'i-93', 'i-95', 'route 128'],
                'pageSlug'       => 'boston-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'las-vegas-nv',
                'label'          => 'Las Vegas, NV',
                'city'           => 'Las Vegas',
                'region'         => 'NV',
                'country'        => 'US',
                'lat'            => 36.1699,
                'lng'            => -115.1398,
                'corridor'       => 'I-15 / US-95 / I-215 Southwest Desert Freight Corridor',
                'postalPrefixes' => ['891', '890'],
                'aliases'        => ['nevada', 'vegas', 'clark county', 'henderson', 'summerlin', 'i-15', 'us-95', 'i-215'],
                'pageSlug'       => 'las-vegas-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'minneapolis-mn',
                'label'          => 'Minneapolis, MN',
                'city'           => 'Minneapolis',
                'region'         => 'MN',
                'country'        => 'US',
                'lat'            => 44.9778,
                'lng'            => -93.2650,
                'corridor'       => 'I-94 / I-35W / I-35E / I-494 / I-694 Twin Cities Freight Hub',
                'postalPrefixes' => ['554', '551', '553'],
                'aliases'        => ['minnesota', 'twin cities', 'st paul', 'saint paul', 'bloomington', 'hennepin', 'i-94', 'i-35', 'i-494'],
                'pageSlug'       => 'minneapolis-truck-accident-lawyers',
                'quickChip'      => false,
            ],

            // Phase 3 US–Canada Cross-Border Corridors (live directories + cross-border routing)
            [
                'id'             => 'toronto-on',
                'label'          => 'Toronto / GTA, ON',
                'city'           => 'Toronto',
                'region'         => 'ON',
                'country'        => 'CA',
                'lat'            => 43.6532,
                'lng'            => -79.3832,
                'corridor'       => 'Hwy 401 & QEW Cross-Border Corridor',
                'postalPrefixes' => ['M1', 'M2', 'M3', 'M4', 'M5', 'M6', 'M8', 'M9', 'L4', 'L5', 'L6'],
                'aliases'        => ['ontario', 'canada', 'gta', 'mississauga', 'brampton', '401'],
                'pageSlug'       => 'toronto-truck-accident-lawyers',
                'quickChip'      => true,
            ],
            [
                'id'             => 'montreal-qc',
                'label'          => 'Montreal, QC',
                'city'           => 'Montreal',
                'region'         => 'QC',
                'country'        => 'CA',
                'lat'            => 45.5017,
                'lng'            => -73.5673,
                'corridor'       => 'Autoroute 40 / 20 / Port of Montreal / I-87',
                'postalPrefixes' => ['H1', 'H2', 'H3', 'H4', 'H7', 'H8', 'H9', 'J4'],
                'aliases'        => ['quebec', 'québec', 'montréal', 'canada', 'saaq', 'laval', 'i-87', 'autoroute 40'],
                'pageSlug'       => 'montreal-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'vancouver-bc',
                'label'          => 'Vancouver, BC',
                'city'           => 'Vancouver',
                'region'         => 'BC',
                'country'        => 'CA',
                'lat'            => 49.2827,
                'lng'            => -123.1207,
                'corridor'       => 'Hwy 1 / Port of Vancouver / I-5 Border',
                'postalPrefixes' => ['V3', 'V4', 'V5', 'V6'],
                'aliases'        => ['british columbia', 'canada', 'surrey', 'lower mainland'],
                'pageSlug'       => 'vancouver-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'windsor-on',
                'label'          => 'Windsor, ON',
                'city'           => 'Windsor',
                'region'         => 'ON',
                'country'        => 'CA',
                'lat'            => 42.3149,
                'lng'            => -83.0364,
                'corridor'       => 'Hwy 401 / Ambassador Bridge & Gordie Howe Cross-Border Hub',
                'postalPrefixes' => ['N8', 'N9'],
                'aliases'        => ['ontario', 'canada', 'essex county', 'ambassador bridge', 'gordie howe', 'detroit border', '401'],
                'pageSlug'       => 'windsor-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'calgary-ab',
                'label'          => 'Calgary, AB',
                'city'           => 'Calgary',
                'region'         => 'AB',
                'country'        => 'CA',
                'lat'            => 51.0447,
                'lng'            => -114.0719,
                'corridor'       => 'Trans-Canada Hwy 1 / Hwy 2 (QEII) / Deerfoot Trail & Coutts US–Canada Corridor',
                'postalPrefixes' => ['T1Y', 'T2', 'T3'],
                'aliases'        => ['alberta', 'canada', 'yyc', 'deerfoot', 'qeii', 'hwy 2', 'trans-canada', 'coutts'],
                'pageSlug'       => 'calgary-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'edmonton-ab',
                'label'          => 'Edmonton, AB',
                'city'           => 'Edmonton',
                'region'         => 'AB',
                'country'        => 'CA',
                'lat'            => 53.5461,
                'lng'            => -113.4938,
                'corridor'       => 'Hwy 2 (QEII) / Yellowhead Hwy 16 / Anthony Henday & Alberta Oilfield Freight Hub',
                'postalPrefixes' => ['T5', 'T6'],
                'aliases'        => ['alberta', 'canada', 'yeg', 'yellowhead', 'hwy 16', 'qeii', 'anthony henday', 'oilfield'],
                'pageSlug'       => 'edmonton-truck-accident-lawyers',
                'quickChip'      => false,
            ],
            [
                'id'             => 'winnipeg-mb',
                'label'          => 'Winnipeg, MB',
                'city'           => 'Winnipeg',
                'region'         => 'MB',
                'country'        => 'CA',
                'lat'            => 49.8951,
                'lng'            => -97.1384,
                'corridor'       => 'Trans-Canada Hwy 1 / Hwy 75 (I-29) / Perimeter Hwy & CentrePort Canada Hub',
                'postalPrefixes' => ['R2', 'R3'],
                'aliases'        => ['manitoba', 'canada', 'ywg', 'centreport', 'mpi', 'hwy 75', 'trans-canada', 'i-29'],
                'pageSlug'       => 'winnipeg-truck-accident-lawyers',
                'quickChip'      => false,
            ],
        ];

        // Resolve ONLY real published WordPress pages so the combobox never routes to a 404.
        foreach ($raw as &$loc) {
            $page = get_page_by_path($loc['pageSlug'], OBJECT, 'page');
            if ($page instanceof \WP_Post && $page->post_status === 'publish') {
                $loc['hasLivePage'] = true;
                $loc['url']         = get_permalink($page);
            } else {
                $loc['hasLivePage'] = false;
                $loc['url']         = '';
            }
        }
        unset($loc);

        return $raw;
    }

    /**
     * Returns ALL published regional/state hub directories.
     * Combines curated ordering with automatic discovery of any future published `wp:tald/state-hub` page
     * so newly added state/provincial hubs appear automatically in top nav, mobile drawer, /locations/, and footer.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function stateHubs(): array
    {
        static $cached = null;
        if (is_array($cached)) {
            return $cached;
        }

        $defs = [
            'tennessee-truck-accident-lawyers'      => ['label' => 'Tennessee', 'code' => 'TN', 'country' => 'US', 'corridor' => 'I-40, I-65, I-24, I-75 & I-55'],
            'texas-truck-accident-lawyers'          => ['label' => 'Texas', 'code' => 'TX', 'country' => 'US', 'corridor' => 'I-10, I-20, I-35, I-45 & Permian Basin'],
            'california-truck-accident-lawyers'     => ['label' => 'California', 'code' => 'CA', 'country' => 'US', 'corridor' => 'I-5, CA-99, I-10, I-80 & Major Ports'],
            'florida-truck-accident-lawyers'        => ['label' => 'Florida', 'code' => 'FL', 'country' => 'US', 'corridor' => 'I-95, I-75, I-4 & I-10 Freight Corridors'],
            'georgia-truck-accident-lawyers'        => ['label' => 'Georgia', 'code' => 'GA', 'country' => 'US', 'corridor' => 'I-75, I-85, I-285, I-16 & Port of Savannah'],
            'pennsylvania-truck-accident-lawyers'   => ['label' => 'Pennsylvania', 'code' => 'PA', 'country' => 'US', 'corridor' => 'I-81, I-76 PA Turnpike, I-78 & I-95'],
            'ohio-truck-accident-lawyers'           => ['label' => 'Ohio', 'code' => 'OH', 'country' => 'US', 'corridor' => 'I-70, I-71, I-75 & I-80 Ohio Turnpike'],
            'new-york-state-truck-accident-lawyers' => ['label' => 'New York State', 'code' => 'NY', 'country' => 'US', 'corridor' => 'I-95, I-90 NYS Thruway & Peace Bridge'],
            'missouri-truck-accident-lawyers'       => ['label' => 'Missouri', 'code' => 'MO', 'country' => 'US', 'corridor' => 'I-70, I-55, I-44, I-35 & Mississippi River Hubs'],
            'canada-truck-accident-lawyers'         => ['label' => 'Canada & Cross-Border', 'code' => 'CA', 'country' => 'CA', 'corridor' => 'Hwy 401, QEW, Hwy 1, A-40 & US Borders'],
        ];

        $pages = get_posts([
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'posts_per_page' => 200,
            's'              => 'tald/state-hub',
        ]);

        $discovered = [];
        foreach ($pages as $page) {
            if (!$page instanceof \WP_Post || !str_contains($page->post_content, 'tald/state-hub')) {
                continue;
            }
            $slug  = $page->post_name;
            $attrs = [];
            if (preg_match('/<!--\s*wp:tald\/state-hub\s+(\{.*?\})\s*\/-->/s', $page->post_content, $m)) {
                $decoded = json_decode($m[1], true);
                if (is_array($decoded)) {
                    $attrs = $decoded;
                }
            }
            $base = $defs[$slug] ?? [];
            $code = strtoupper((string) ($attrs['state_code'] ?? $base['code'] ?? ''));
            $isCa = ($slug === 'canada-truck-accident-lawyers') || (strtolower((string) ($attrs['state'] ?? '')) === 'canada');
            $discovered[$slug] = [
                'slug'     => $slug,
                'label'    => (string) ($base['label'] ?? $attrs['state_label'] ?? $page->post_title),
                'code'     => $code,
                'country'  => $isCa ? 'CA' : (string) ($base['country'] ?? 'US'),
                'corridor' => (string) ($base['corridor'] ?? $attrs['corridor'] ?? ''),
                'url'      => get_permalink($page),
            ];
        }

        // Preserve curated order first, then append any newly published future hubs alphabetically
        $live = [];
        foreach (array_keys($defs) as $slug) {
            if (isset($discovered[$slug])) {
                $live[] = $discovered[$slug];
                unset($discovered[$slug]);
            }
        }
        if (!empty($discovered)) {
            usort($discovered, static fn(array $a, array $b): int => strcmp((string) $a['label'], (string) $b['label']));
            foreach ($discovered as $extra) {
                $live[] = $extra;
            }
        }

        $cached = $live;
        return $cached;
    }

    /**
     * Returns ALL published city directory pages — combining registered Locations with
     * automatic discovery of any future published `wp:tald/city-directory` page.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function liveCityDirectories(): array
    {
        static $cached = null;
        if (is_array($cached)) {
            return $cached;
        }

        $bySlug = [];
        foreach (self::all() as $loc) {
            if (!empty($loc['hasLivePage']) && !empty($loc['url'])) {
                $bySlug[(string) $loc['pageSlug']] = $loc;
            }
        }

        $pages = get_posts([
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'posts_per_page' => 250,
            's'              => 'tald/city-directory',
        ]);

        foreach ($pages as $page) {
            if (!$page instanceof \WP_Post || !str_contains($page->post_content, 'tald/city-directory')) {
                continue;
            }
            $slug = $page->post_name;
            if (isset($bySlug[$slug])) {
                continue;
            }
            $attrs = [];
            if (preg_match('/<!--\s*wp:tald\/city-directory\s+(\{.*?\})\s*\/-->/s', $page->post_content, $m)) {
                $decoded = json_decode($m[1], true);
                if (is_array($decoded)) {
                    $attrs = $decoded;
                }
            }
            $label  = (string) ($attrs['city_label'] ?? $page->post_title);
            $parts  = array_map('trim', explode(',', $label));
            $city   = $parts[0] ?? $label;
            $region = strtoupper($parts[1] ?? '');
            $caProv = ['ON', 'QC', 'BC', 'AB', 'MB', 'SK', 'NS', 'NB', 'NL', 'PE'];
            $bySlug[$slug] = [
                'id'          => sanitize_title($slug),
                'label'       => $label,
                'city'        => $city,
                'region'      => $region,
                'country'     => in_array($region, $caProv, true) ? 'CA' : 'US',
                'corridor'    => (string) ($attrs['corridor'] ?? ''),
                'pageSlug'    => $slug,
                'hasLivePage' => true,
                'url'         => get_permalink($page),
            ];
        }

        $cached = array_values($bySlug);
        return $cached;
    }

    /**
     * Returns live city directories whose state/country does not yet have a regional hub
     * (e.g., Chicago IL, Newark NJ, Phoenix AZ, Charlotte NC, Indianapolis IN, Detroit MI).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function standaloneCities(): array
    {
        $hubCodes = [];
        $hasCaHub = false;
        foreach (self::stateHubs() as $hub) {
            if (($hub['country'] ?? 'US') === 'CA') {
                $hasCaHub = true;
            } elseif (!empty($hub['code'])) {
                $hubCodes[strtoupper((string) $hub['code'])] = true;
            }
        }

        $standalone = [];
        foreach (self::liveCityDirectories() as $loc) {
            $country = strtoupper((string) ($loc['country'] ?? 'US'));
            $region  = strtoupper((string) ($loc['region'] ?? ''));
            if ($country === 'CA' && $hasCaHub) {
                continue;
            }
            if ($country === 'US' && isset($hubCodes[$region])) {
                continue;
            }
            $standalone[] = $loc;
        }
        return $standalone;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function faqs(): array
    {
        return [
            [
                'id'       => 'first-24-hours',
                'question' => 'What matters most in the first 24–72 hours after a commercial truck crash?',
                'summary'  => 'Medical stability comes first. Right after that, preserving electronic truck data is the single most time-sensitive step.',
                'bullets'  => [
                    'Seek medical evaluation even if symptoms feel delayed—adrenaline masks spinal and head injuries.',
                    'Keep the police report number, carrier USDOT number (printed on the cab door), and any witness contacts.',
                    'Decline recorded statements to the trucking company’s insurer until counsel reviews the facts.',
                    'A trucking attorney can issue a formal preservation (spoliation) letter to lock down ELD logs, dashcam video, and ECM black-box data before automatic overwrite cycles.',
                ],
            ],
            [
                'id'       => 'filing-deadlines',
                'question' => 'How long do I have to file a truck accident claim in Tennessee and other states?',
                'summary'  => 'Filing deadlines vary sharply by state—and critical carrier records can be overwritten much sooner.',
                'bullets'  => [
                    'Tennessee allows just 1 year from the date of the crash to file a personal injury lawsuit—one of the strictest deadlines in the United States.',
                    'Other states (such as Texas and Georgia) and most Canadian provinces generally allow 2 years, with shorter notice windows if a public road authority is involved.',
                    'Under federal FMCSA rules, motor carriers only have to retain driver ELD hours-of-service logs for 6 months unless formally preserved.',
                ],
                'note'     => 'This is general information, not legal advice. Confirm exact deadlines with a licensed attorney in the crash jurisdiction.',
            ],
            [
                'id'       => 'fees-and-costs',
                'question' => 'Is there any upfront fee for a case review or representation?',
                'summary'  => 'Case reviews requested through this directory are free and confidential, and listed trial firms work on contingency.',
                'bullets'  => [
                    'No upfront retainer or hourly billing to evaluate whether you have a viable commercial trucking claim.',
                    'Contingency fee agreements mean legal fees are only collected if compensation is recovered; specific percentages and expense terms are disclosed in writing before you sign.',
                    'Submitting a case review request never obligates you to hire any firm.',
                ],
            ],
            [
                'id'       => 'multiple-liable-parties',
                'question' => 'Who can be held responsible beyond the truck driver?',
                'summary'  => 'Commercial trucking collisions rarely involve a single party; thorough investigations examine the full freight chain.',
                'bullets'  => [
                    'Motor carrier (negligent hiring, dispatch pressure, hours-of-service violations, poor maintenance).',
                    'Shipper or third-party cargo loader (overweight or improperly secured freight causing rollovers or cargo shift).',
                    'Maintenance contractor or parts manufacturer (defective brakes, tires, or underride guards).',
                    'Freight broker (hiring a carrier with documented out-of-service safety violations).',
                ],
            ],
            [
                'id'       => 'interstate-cross-border',
                'question' => 'What if the truck or carrier is registered in another state or Canada?',
                'summary'  => 'Interstate and cross-border freight crashes involve federal FMCSA safety rules alongside local state or provincial insurance laws.',
                'bullets'  => [
                    'Commercial trucks operating across state lines are governed by federal FMCSA safety regulations regardless of where the carrier is headquartered.',
                    'When a crash involves an out-of-state or cross-border US/Canadian carrier, experienced trucking counsel identifies all insurance layers and files in the proper jurisdiction.',
                ],
            ],
        ];
    }
}
