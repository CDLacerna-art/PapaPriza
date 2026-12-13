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
        background: var(--color-page, #fff5f8);
        border: 1px solid var(--color-surface-hover, #f3d5df);
        color: var(--color-text, #4a3038);
        font-family: var(--font-body, system-ui, -apple-system, "Segoe UI", sans-serif);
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
        border: 1px solid var(--color-border, #e5bdcc);
        border-radius: 999px;
        background: var(--color-surface-soft, #fce7ef);
        color: var(--color-text-muted, #6b3f4c);
        font-family: var(--font-body, system-ui, -apple-system, "Segoe UI", sans-serif);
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
        background: var(--color-brand, #a83f68);
        border-color: var(--color-brand, #a83f68);
        color: #ffffff;
    }

    .admin-nav-actions .nav-pill--active:hover {
        background: var(--color-brand-hover, #8f3257);
        color: #ffffff;
    }

    .admin-nav-actions .order-count-badge {
        display: inline-grid;
        place-items: center;
        min-width: 24px;
        min-height: 24px;
        padding: 0 7px;
        border-radius: 999px;
        background: #6b203f;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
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
        outline: var(--focus-outline, 3px solid #a83f68);
        outline-offset: var(--focus-offset, 2px);
    }

    @media (max-width: 768px) {
        .admin-nav-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
            align-items: stretch;
            gap: 8px;
        }

        .admin-nav-actions .admin-user-pill {
            grid-column: 1 / -1;
            min-width: 0;
        }

        .admin-nav-actions .nav-pill,
        .admin-nav-actions form,
        .admin-nav-actions .nav-logout {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 380px) {
        .admin-nav-actions {
            grid-template-columns: minmax(0, 1fr);
        }

        .admin-nav-actions .admin-user-pill {
            grid-column: auto;
        }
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
       data-actionable-orders-url="{{ route('admin.orders.actionable-count') }}"
       @if(request()->routeIs('admin.orders')) aria-current="page" @endif>
        Orders &amp; Reports
        <span
            class="order-count-badge"
            data-actionable-order-count
            aria-label="{{ $actionableOrderCount }} pending orders"
            @if ($actionableOrderCount === 0) hidden @endif
        >{{ $actionableOrderCount }}</span>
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

<script>
    (function () {
        const ordersLink = document.querySelector('[data-actionable-orders-url]');
        const countBadge = document.querySelector('[data-actionable-order-count]');
        if (!ordersLink || !countBadge) return;

        let requestInProgress = false;
        let timerId = null;

        async function refreshPendingCount() {
            if (document.hidden || requestInProgress) return;
            requestInProgress = true;

            try {
                const response = await fetch(ordersLink.dataset.actionableOrdersUrl, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });

                if (response.status === 401 || response.status === 403 || response.redirected) {
                    stopPolling();
                    return;
                }
                if (!response.ok) return;

                const result = await response.json();
                if (!Number.isInteger(result.count) || result.count < 0) return;

                countBadge.textContent = String(result.count);
                countBadge.setAttribute('aria-label', `${result.count} pending orders`);
                countBadge.hidden = result.count === 0;
            } catch (_) {
                // A transient polling failure leaves the server-rendered count visible.
            } finally {
                requestInProgress = false;
            }
        }

        function stopPolling() {
            if (timerId !== null) {
                window.clearInterval(timerId);
                timerId = null;
            }
        }

        function startPolling() {
            stopPolling();
            if (!document.hidden) {
                refreshPendingCount();
                timerId = window.setInterval(refreshPendingCount, 30000);
            }
        }

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) stopPolling();
            else startPolling();
        });

        startPolling();
    })();
</script>
