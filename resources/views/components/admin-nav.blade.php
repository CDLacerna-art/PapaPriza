<style>
    .admin-nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .admin-nav-actions .admin-user-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        min-height: 44px;
        border-radius: 999px;
        background: #fff5f8;
        border: 1px solid #f3d5df;
        color: #4a3038;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 600;
    }

    .admin-nav-actions .nav-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        min-height: 44px;
        min-width: 44px;
        border: 1px solid #e5bdcc;
        border-radius: 999px;
        background: #fce7ef;
        color: #6b3f4c;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .admin-nav-actions .nav-pill:hover {
        background: #f4d0de;
        color: #4a3038;
    }

    .admin-nav-actions .nav-pill--active {
        background: #a83f68;
        border-color: #a83f68;
        color: #ffffff;
    }

    .admin-nav-actions .nav-pill--active:hover {
        background: #8f3257;
        color: #ffffff;
    }

    .admin-nav-actions .nav-logout {
        background: #6b3f4c;
        border-color: #6b3f4c;
        color: #ffffff;
    }

    .admin-nav-actions .nav-logout:hover {
        background: #4a3038;
        color: #ffffff;
    }

    .admin-nav-actions :where(a, button):focus-visible {
        outline: 3px solid #4a3038;
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-nav-actions .nav-pill {
            transition-duration: 0.001ms !important;
        }
    }
</style>

<nav class="admin-nav-actions" aria-label="Admin navigation">
    @auth
        <span class="admin-user-pill">
            <span aria-hidden="true">👤</span>
            <span>{{ Auth::user()->name }}</span>
        </span>
    @endauth

    <a href="{{ route('admin.orders') }}"
       class="nav-pill {{ request()->routeIs('admin.orders') ? 'nav-pill--active' : '' }}"
       @if(request()->routeIs('admin.orders')) aria-current="page" @endif>
        Orders &amp; Reports
    </a>
    <a href="{{ route('admin.logs') }}"
       class="nav-pill {{ request()->routeIs('admin.logs') ? 'nav-pill--active' : '' }}"
       @if(request()->routeIs('admin.logs')) aria-current="page" @endif>
        Activity Logs
    </a>
    <a href="{{ route('admin.users.index') }}"
       class="nav-pill {{ request()->routeIs('admin.users.*') ? 'nav-pill--active' : '' }}"
       @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
        Users
    </a>
    <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0; display: inline;">
        @csrf
        <button type="submit" class="nav-pill nav-logout">Log Out</button>
    </form>
</nav>
