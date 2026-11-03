{{-- Store + website information for search engines (homepage only) --}}
@php
    $phone = (string) config('store.phone');
    $realPhone = $phone !== '' && ! str_contains($phone, 'X');
    $socials = array_values(array_filter((array) config('store.social', []), fn ($url) => filled($url) && $url !== '#'));

    $storeLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'GroceryStore',
        'name' => config('store.name'),
        'description' => config('store.description'),
        'url' => url('/'),
        'telephone' => $realPhone ? $phone : null,
        'email' => config('store.email'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Sector 6, Musharaf Colony, Hawksbay Road',
            'addressLocality' => 'Karachi',
            'addressCountry' => 'PK',
        ],
        'sameAs' => $socials ?: null,
    ]);

    $siteLd = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('store.name'),
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('shop') . '?search={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp

<script type="application/ld+json">@json($storeLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
<script type="application/ld+json">@json($siteLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>