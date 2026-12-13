<header class="site-header">
    <nav class="site-nav" aria-label="Primary">
        <div class="nav-top-row">
            <a class="brand" href="{{ url('/') }}">
                <img class="nav-logo" src="{{ asset('Images/flamingo_pizza.svg') }}" alt="PapaPriza home" width="58" height="58">
                <span>PAPAPRIZA</span>
            </a>

            <button
                type="button"
                class="nav-toggle"
                id="navToggleBtn"
                aria-expanded="false"
                aria-controls="primary-nav-links"
                aria-label="Toggle navigation menu"
            >
                <span class="nav-toggle-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
                <span class="nav-toggle-text">Menu</span>
            </button>
        </div>

        <div class="nav-links" id="primary-nav-links">
            <div class="nav-primary-links" aria-label="Main pages">
                <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Home</a>
                <a href="{{ url('/menu') }}" @if(request()->is('menu')) aria-current="page" @endif>Menu</a>
                <a href="{{ url('/contact') }}" @if(request()->is('contact')) aria-current="page" @endif>Contact</a>
            </div>

            <div class="nav-account-actions" aria-label="Account actions">
                @auth
                    @if (strtolower((string) Auth::user()->email) === strtolower((string) config('app.admin_email')))
                        <span class="nav-user-status" title="Signed in as Administrator">
                            <span aria-hidden="true">👤</span> Admin: {{ Auth::user()->name }}
                        </span>
                        <a href="{{ route('admin.orders') }}" class="nav-admin-link">Admin Panel</a>
                        <form action="{{ route('admin.logout') }}" method="POST" class="nav-logout-form">
                            @csrf
                            <button type="submit">Admin Logout</button>
                        </form>
                    @else
                        <span class="nav-user-status" title="Signed in customer">
                            <span aria-hidden="true">👤</span> {{ Auth::user()->name }}
                        </span>
                        <a href="{{ route('customer.orders') }}" @if(request()->routeIs('customer.orders')) aria-current="page" @endif>My Orders</a>
                        <form action="{{ route('customer.logout') }}" method="POST" class="nav-logout-form">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('customer.login') }}" @if(request()->routeIs('customer.login')) aria-current="page" @endif>Customer Login</a>
                    <a href="{{ route('customer.register') }}" @if(request()->routeIs('customer.register')) aria-current="page" @endif>Create Account</a>
                @endauth
            </div>
        </div>
    </nav>
</header>

<script>
    (function () {
        const toggleBtn = document.getElementById('navToggleBtn');
        const navLinks = document.getElementById('primary-nav-links');
        if (!toggleBtn || !navLinks) return;

        toggleBtn.addEventListener('click', function () {
            const expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
            toggleBtn.setAttribute('aria-expanded', String(!expanded));
            navLinks.classList.toggle('is-open', !expanded);
        });
    })();
</script>
