@php
    $defaultTitle = 'Khan Super Store | Online Grocery & General Store in Karachi';

    $defaultDescription = 'Shop groceries, daal, aata, rice, cooking oil, snacks, chocolates and household essentials online from Khan Super Store, Karachi. Fresh groceries delivered to your door.';

    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' . rawurlencode('Assalam o Alaikum! I would like to order from Khan Super Store.');
@endphp

<!DOCTYPE html>
<html lang="en" class="no-js">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="theme-color" content="#138a4f">

    {{-- SEO --}}
    <title>@yield('title', $defaultTitle)</title>

    <meta name="description"
          content="@yield('meta_description', $defaultDescription)">

        <link rel="canonical" href="{{ url()->current() }}{{ request()->integer('page') > 1 ? '?page=' . request()->integer('page') : '' }}">
    @if (request()->routeIs('home'))
        @include('partials.seo-home')
    @endif

    {{-- Open Graph --}}
    <meta property="og:site_name"
          content="{{ config('store.name') }}">

    <meta property="og:type"
          content="@yield('og_type', 'website')">

    <meta property="og:title"
          content="@yield('title', $defaultTitle)">

    <meta property="og:description"
          content="@yield('meta_description', $defaultDescription)">

    <meta property="og:url"
          content="{{ url()->current() }}">

    @hasSection('meta_image')
        <meta property="og:image" content="@yield('meta_image')">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="@yield('meta_image')">
    @else
        <meta name="twitter:card" content="summary">
    @endif

    {{-- Favicon --}}
    <link rel="icon"
          href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🛒%3C/text%3E%3C/svg%3E">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
          rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          rel="stylesheet">

    {{-- Store CSS --}}
    <link href="{{ asset('css/store.css') }}?v={{ @filemtime(public_path('css/store.css')) }}"
          rel="stylesheet">


  <link href="{{ asset('css/components.css') }}?v={{ @filemtime(public_path('css/components.css')) }}" rel="stylesheet">

    {{-- JavaScript enabled --}}
    <script>
        document.documentElement.classList.replace('no-js', 'js');
    </script>

    @stack('head')

        <link href="{{ asset('css/theme.css') }}?v={{ @filemtime(public_path('css/theme.css')) }}" rel="stylesheet">


            <link href="{{ asset('css/shell.css') }}?v={{ @filemtime(public_path('css/shell.css')) }}" rel="stylesheet">


                <link href="{{ asset('css/listing.css') }}?v={{ @filemtime(public_path('css/listing.css')) }}" rel="stylesheet">

                    <link href="{{ asset('css/flow.css') }}?v={{ @filemtime(public_path('css/flow.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/account.css') }}?v={{ @filemtime(public_path('css/account.css')) }}" rel="stylesheet">

                @stack('late')
</head>

<body>

    {{-- Page Loader --}}
    <div id="kssLoader" aria-hidden="true">
        <div class="kss-loader-inner">

            <div class="kss-loader-ring">
                <span class="ring"></span>
                <i class="fa-solid fa-basket-shopping"></i>
            </div>

            <p>Khan Super Store</p>

        </div>
    </div>

    {{-- Skip to Content --}}
    <a class="visually-hidden-focusable" href="#main">
        Skip to content
    </a>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main id="main">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Floating WhatsApp --}}
    <a href="{{ $waLink }}"
       class="kss-float-btn kss-whatsapp"
       target="_blank"
       rel="noopener"
       aria-label="Order on WhatsApp">

        <i class="fa-brands fa-whatsapp"></i>

    </a>

    {{-- Back To Top --}}
    <button type="button"
            class="kss-float-btn kss-top"
            id="backToTop"
            aria-label="Back to top">

        <i class="fa-solid fa-arrow-up"></i>

    </button>


    @include('partials.quick-view-modal')

    {{-- Toast --}}
    <div class="kss-toast-container"
         id="toastContainer"
         aria-live="polite">
    </div>

   <script>
    window.KSS_FLASH = {
        success: @json(session('success')),
        error: @json(session('error')),
        warning: @json(session('warning')),
        info: @json(session('info'))
    };
</script>


       <script>
                 window.KSS_ROUTES = { cart: @json(url('/cart')), checkout: @json(route('checkout.index')), wishlist: @json(url('/wishlist')) };
</script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    {{-- Store JS --}}
    <script src="{{ asset('js/store.js') }}?v={{ @filemtime(public_path('js/store.js')) }}">
    </script>

        <script src="{{ asset('js/effects.js') }}?v={{ @filemtime(public_path('js/effects.js')) }}"></script>

        <script src="{{ asset('js/shop.js') }}?v={{ @filemtime(public_path('js/shop.js')) }}"></script>

        <script src="{{ asset('js/cart.js') }}?v={{ @filemtime(public_path('js/cart.js')) }}"></script>


           <script src="{{ asset('js/wishlist.js') }}?v={{ @filemtime(public_path('js/wishlist.js')) }}"></script>


               <script src="{{ asset('js/shell.js') }}?v={{ @filemtime(public_path('js/shell.js')) }}"></script>

    @stack('scripts')

</body>
</html>