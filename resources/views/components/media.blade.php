@props(['src' => null, 'alt' => '', 'emoji' => '🛒', 'label' => null, 'theme' => 'default', 'eager' => false])

<div {{ $attributes->class(['kss-media', 'no-image' => blank($src)]) }}>
    @if (filled($src))
        <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
             onerror="this.closest('.kss-media').classList.add('no-image');this.remove();">
    @endif

    {{-- Designed fallback: shown when there is no image, or when the image fails to load --}}
    <div class="kss-art kss-art--{{ $theme ?: 'default' }}" aria-hidden="true">
        <span class="kss-art-emoji">{{ $emoji ?: '🛒' }}</span>
        @if (filled($label))
            <span class="kss-art-label">{{ $label }}</span>
        @endif
    </div>
</div>