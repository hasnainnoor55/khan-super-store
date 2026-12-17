<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0b3d24">

    <title>@yield('title', 'Admin | Khan Super Store')</title>

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🛒%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <link href="{{ asset('css/store.css') }}?v={{ @filemtime(public_path('css/store.css')) }}" rel="stylesheet">

    <link href="{{ asset('css/components.css') }}?v={{ @filemtime(public_path('css/components.css')) }}" rel="stylesheet">

    <link href="{{ asset('css/admin.css') }}?v={{ @filemtime(public_path('css/admin.css')) }}" rel="stylesheet">

    <script>
        document.documentElement.classList.replace('no-js', 'js');
    </script>

    @stack('head')

        <link href="{{ asset('css/theme.css') }}?v={{ @filemtime(public_path('css/theme.css')) }}" rel="stylesheet">
</head>

<body class="admin-body">

@hasSection('bare')

    {{-- Pages without the sidebar (admin login) --}}
    @yield('content')

@else

    <div class="admin-shell">

        <aside class="admin-sidebar" id="adminSidebar">
            @include('admin.partials.sidebar')
        </aside>

        <div class="admin-overlay" id="adminOverlay"></div>

        <div class="admin-main">

            <header class="admin-topbar">

                <button
                    type="button"
                    class="admin-menu-btn"
                    id="adminMenuBtn"
                    aria-label="Open menu"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>

                <h1 class="admin-page-title">
                    @yield('page_title', 'Dashboard')
                </h1>

                <div class="ms-auto d-flex align-items-center gap-2">

                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-kss-outline btn-sm d-none d-sm-inline-flex"
                    >
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        View store
                    </a>

                    <div class="dropdown">

                        <button
                            class="admin-user"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >

                            <span class="admin-avatar">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>

                            <span class="d-none d-md-block text-start">

                                <strong>
                                    {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}
                                </strong>

                                <small>
                                    Administrator
                                </small>

                            </span>

                            <i class="fa-solid fa-chevron-down small d-none d-md-block"></i>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end kss-dropdown">

                            <li class="px-3 py-2 small text-muted text-break">
                                {{ auth()->user()->email }}
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a
                                    class="dropdown-item"
                                    href="{{ route('home') }}"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    <i class="fa-solid fa-store me-2"></i>
                                    View store
                                </a>
                            </li>

                            <li>

                                <form method="POST" action="{{ route('admin.logout') }}">

                                    @csrf

                                    <button
                                        type="submit"
                                        class="dropdown-item text-danger"
                                    >
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>
                                        Logout
                                    </button>

                                </form>

                            </li>

                        </ul>

                    </div>

                </div>

            </header>

            <main class="admin-content">
                @yield('content')
            </main>

        </div>

    </div>

@endif

<div
    class="kss-toast-container"
    id="toastContainer"
    aria-live="polite"
></div>

<script>
    window.KSS_FLASH = {
        success: @json(session('success')),
        error: @json(session('error')),
        warning: @json(session('warning')),
        info: @json(session('info'))
    };
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/store.js') }}?v={{ @filemtime(public_path('js/store.js')) }}"></script>

<script src="{{ asset('js/admin.js') }}?v={{ @filemtime(public_path('js/admin.js')) }}"></script>

@stack('scripts')

</body>
</html>