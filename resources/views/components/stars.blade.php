@props(['rating' => 0, 'count' => null])

@php
    // Round to the nearest half star
    $rounded = round(max(0, min(5, (float) $rating)) * 2) / 2;
@endphp

<span {{ $attributes->class(['kss-stars']) }} role="img" aria-label="Rated {{ number_format((float) $rating, 1) }} out of 5">
    @for ($i = 1; $i <= 5; $i++)
        @if ($rounded >= $i)
            <i class="fa-solid fa-star"></i>
        @elseif ($rounded >= $i - 0.5)
            <i class="fa-solid fa-star-half-stroke"></i>
        @else
            <i class="fa-regular fa-star"></i>
        @endif
    @endfor
    @if ($count !== null)
        <small class="kss-stars-count">({{ $count }})</small>
    @endif
</span>