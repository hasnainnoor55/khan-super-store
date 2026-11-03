{{-- Usage: @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Current page' => null]]) --}}
@php
    $crumbs = [];
    $position = 1;

    foreach ($items as $label => $url) {
        $crumb = ['@type' => 'ListItem', 'position' => $position++, 'name' => (string) $label];

        if ($url) {
            $crumb['item'] = $url;
        }

        $crumbs[] = $crumb;
    }

    $breadcrumbLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $crumbs,
    ];
@endphp

<nav aria-label="breadcrumb" class="kss-breadcrumb">
    <ol class="breadcrumb mb-3">
        @foreach ($items as $label => $url)
            @if ($url && ! $loop->last)
                <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
            @else
                <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
            @endif
        @endforeach
    </ol>
</nav>

<script type="application/ld+json">@json($breadcrumbLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>