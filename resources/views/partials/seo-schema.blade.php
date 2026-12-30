<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => 'Bengkel Mas Das Balai Karya',
    'description' => 'Pembuatan, modifikasi, penjualan, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.',
    'url' => url('/'),
    'image' => asset('images/mekanik.jpg'),
    'logo' => asset('images/logo-hd.png'),
    'telephone' => '+6285642219597',
    'hasMap' => 'https://maps.app.goo.gl/ULxf7SndVmWbEfVG9',
    'sameAs' => [
        'https://www.instagram.com/bengkel_masdasbalaikarya?igsh=MXNlcTJ1NHlvZWZpOA',
        'https://www.tiktok.com/@bengkel.mas.das?_r=1&_t=ZS-97Q0SDmSG19',
        'https://youtube.com/@masdasbalaikarya6466?si=Fan_B3LuR54TIXVE',
    ],
    'openingHoursSpecification' => [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => '08:00',
            'closes' => '17:00',
        ],
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => 'Saturday',
            'opens' => '08:00',
            'closes' => '14:00',
        ],
    ],
    'areaServed' => [
        '@type' => 'Country',
        'name' => 'Indonesia',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>

