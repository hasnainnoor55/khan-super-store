@php
    $detailed = $detailed ?? false;
@endphp

<article class="kss-cat kss-tilt {{ $detailed ? 'kss-cat--detailed' : '' }}" data-tilt="6">

    <x-media
        :src="$category->image ? $category->image_url : null"
        :alt="$category->name"
        :emoji="$category->icon"
        :theme="$category->slug"
    />

    <div class="kss-cat-body">

        <h3 class="kss-cat-name">
            {{ $category->name }}
        </h3>

        @if ($detailed && $category->description)
            <p class="kss-cat-desc">
                {{ $category->description }}
            </p>
        @endif

        <p class="kss-cat-count">
            {{ $category->products_count ?? $category->products()->count() }}
            Products
        </p>

        <a
            href="{{ route('categories.show', $category->slug) }}"
            class="btn btn-kss-outline btn-sm stretched-link"
        >
            View Products
        </a>

    </div>

</article>