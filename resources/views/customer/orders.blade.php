<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Review your PapaPriza order history and check each order's latest status.">
    <title>My Orders - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            background: #fff5f8;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main.orders-main {
            flex: 1;
            width: 100%;
            padding: 36px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header-card,
        .order,
        .empty {
            background: #ffffff;
            padding: 28px;
            border-radius: 18px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(107, 63, 76, 0.08);
        }

        .order-card-layout {
            display: grid;
            grid-template-columns: minmax(150px, 190px) minmax(0, 1fr);
            align-items: start;
            gap: 24px;
        }

        .order-product-media {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            border: 1px solid #f0dce4;
            border-radius: 16px;
            background: #fff9fb;
        }

        .order-product-media picture,
        .order-product-media img {
            display: block;
            width: 100%;
            height: 100%;
        }

        .order-product-media img {
            object-fit: contain;
            padding: 8px;
        }

        .order-product-image-fallback {
            display: none;
            position: absolute;
            inset: 0;
            place-items: center;
            color: #a83f68;
            font-size: 3.5rem;
            text-align: center;
        }

        .order-product-media--fallback .order-product-image-fallback,
        .order-product-media.image-failed .order-product-image-fallback {
            display: grid;
        }

        .order-product-media.image-failed picture {
            display: none;
        }

        .order-details {
            min-width: 0;
        }

        .order-details h2 {
            margin: 0 0 14px;
            overflow-wrap: anywhere;
        }

        .order-details p {
            overflow-wrap: anywhere;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        h1,
        .order h2,
        .empty h2 {
            color: #a83f68;
            font-family: Georgia, "Times New Roman", serif;
        }

        h1 {
            margin: 0;
            font-size: 32px;
        }

        .order h2,
        .empty h2 {
            margin-top: 0;
        }

        .orders-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .orders-link {
            color: #923153;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 6px 12px;
            border-radius: 22px;
            background: #fce7ef;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .orders-link:hover {
            background: #f3d5df;
        }

        .orders-home-link {
            gap: 10px;
        }

        .orders-home-link:focus-visible {
            outline: 3px solid #a83f68;
            outline-offset: 3px;
        }

        .orders-home-link-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 1rem;
            width: 1rem;
            font-size: 1.2rem;
            line-height: 1;
        }

        .refresh-btn {
            min-height: 44px;
            padding: 8px 16px;
            border-radius: 22px;
            border: 1px solid #d85b87;
            background: #ffffff;
            color: #6b3f4c;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .refresh-btn:hover {
            background: #fff5f8;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 44px;
            min-width: 140px;
            padding: 8px 18px;
            border-radius: 25px;
            background: #fce7ef;
            color: #923153;
            border: 1px solid #e5bdcc;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-weight: 600;
            font-size: 15px;
            line-height: 1.2;
        }

        .status-completed {
            background: #e8f7eb;
            color: #1e5b2c;
            border-color: #9bd8a9;
        }

        .status-cancelled {
            background: #fde8e8;
            color: #8a1c13;
            border-color: #f5b5b5;
        }

        .status-row {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .queue-position {
            margin: 12px 0 0;
            color: #63464f;
            font-size: 0.95rem;
        }

        [hidden] {
            display: none !important;
        }

        .cancel-button {
            cursor: pointer;
            background: #fde8e8;
            color: #8a1c13;
            border: 1px solid #f5b5b5;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .cancel-button:hover {
            background: #8a1c13;
            color: #ffffff;
        }

        .empty {
            text-align: center;
        }

        @media (max-width: 600px) {
            main.orders-main {
                padding: 20px 12px;
            }

            .header-card,
            .order,
            .empty {
                padding: 20px;
            }

            h1 {
                font-size: 26px;
            }

            .order-card-layout {
                grid-template-columns: 88px minmax(0, 1fr);
                gap: 12px;
            }

            .order-product-media {
                border-radius: 12px;
            }

            .order-product-media img {
                padding: 4px;
            }

            .order-product-image-fallback {
                font-size: 2rem;
            }

            .order .status {
                min-width: 0;
                padding-right: 10px;
                padding-left: 10px;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <x-customer-nav />

    <main id="main-content" class="orders-main" tabindex="-1">
        <div class="container">
            @if (session('success'))
                <div class="status-banner status-banner--success" role="status" aria-live="polite">
                    <span aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="status-banner status-banner--error" role="alert" aria-live="assertive">
                    <span aria-hidden="true">⚠</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <section class="header-card" aria-labelledby="orders-heading">
                <div class="topbar">
                    <h1 id="orders-heading">My PapaPriza Orders</h1>
                    <a class="orders-link orders-home-link" href="{{ url('/') }}">
                        <span class="orders-home-link-icon" aria-hidden="true">←</span>
                        <span>Back to Home</span>
                    </a>
                </div>

                <p>Welcome, <strong>{{ Auth::user()->name }}</strong>!</p>
                <p id="refreshStatusText" role="status" aria-live="off">
                    Status checks run every 15 seconds while this page is visible.
                </p>

                <div class="orders-actions">
                    <a class="orders-link" href="{{ url('/menu') }}">Order more pizza</a>
                    <button type="button" id="refreshOrdersBtn" class="refresh-btn">Check status now</button>
                    <button
                        type="button"
                        id="toggleRefreshBtn"
                        class="refresh-btn"
                        aria-pressed="true"
                    >
                        Pause status updates
                    </button>
                </div>
            </section>

            <div id="orderStatusNotification" class="status-banner status-banner--success" role="status" aria-live="polite" hidden></div>

            <section id="orderHistory" aria-label="Order history" data-status-url="{{ route('customer.orders.status') }}">
                @php
                    $hasEagerOrderImage = false;
                @endphp
                @forelse ($orders as $order)
                    @php
                        $menuProduct = collect(config('menu.items', []))->firstWhere('name', $order->pizza_name);
                        $productImage = is_array($menuProduct['image'] ?? null) ? $menuProduct['image'] : null;
                        $hasProductImage = filled($productImage['src'] ?? null);
                        $statusIcons = [
                            'Pending' => '⏳',
                            'Preparing' => '👨‍🍳',
                            'Cooking' => '🔥',
                            'Delivery' => '🛵',
                            'Completed' => '✓',
                            'Cancelled' => '✕',
                        ];
                        $icon = $statusIcons[$order->status] ?? '•';
                        $statusClass = $order->status === 'Cancelled'
                            ? 'status-cancelled'
                            : ($order->status === 'Completed' ? 'status-completed' : '');
                    @endphp
                    <article class="order" data-order-card data-order-id="{{ $order->id }}" data-initial-status="{{ $order->status }}">
                        <div class="order-card-layout">
                            <div class="order-product-media {{ $hasProductImage ? '' : 'order-product-media--fallback' }}">
                                @if ($hasProductImage)
                                    <picture>
                                        @if (! empty($productImage['webp']))
                                            <source
                                                type="image/webp"
                                                srcset="{{ collect($productImage['webp'])->map(fn ($source) => asset(explode(' ', $source)[0]) . ' ' . explode(' ', $source)[1])->implode(', ') }}"
                                                sizes="{{ $productImage['sizes'] ?? '200px' }}"
                                            >
                                        @endif
                                        <img
                                            src="{{ asset($productImage['src']) }}"
                                            alt="{{ $productImage['alt'] ?? $order->pizza_name . ' product image' }}"
                                            width="{{ $productImage['width'] ?? 400 }}"
                                            height="{{ $productImage['height'] ?? 400 }}"
                                            loading="{{ $hasEagerOrderImage ? 'lazy' : 'eager' }}"
                                            decoding="async"
                                            data-order-product-image
                                        >
                                    </picture>
                                    @php($hasEagerOrderImage = true)
                                @endif
                                <span
                                    class="order-product-image-fallback"
                                    role="img"
                                    aria-label="Product image unavailable for {{ $order->pizza_name }}"
                                >
                                    <span aria-hidden="true">{{ $productImage['fallbackIcon'] ?? '🍽️' }}</span>
                                </span>
                            </div>

                            <div class="order-details">
                                <h2>{{ $order->pizza_name }}</h2>

                                <p><strong>Order number:</strong> #{{ $order->id }}</p>
                                <p><strong>Order total:</strong> ₱{{ number_format($order->pizza_price, 2) }}</p>
                                <p><strong>Ordered on:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                                <p><strong>Current status:</strong></p>

                                <div class="status-row">
                                    <span class="status {{ $statusClass }}" data-order-status>
                                        <span aria-hidden="true" data-status-icon>{{ $icon }}</span>
                                        <span data-status-label>{{ $order->status }}</span>
                                    </span>

                                    @if ($order->status === 'Pending')
                                        <form data-cancel-order method="POST" action="{{ route('customer.orders.cancel', $order) }}"
                                            onsubmit="return confirm('Are you sure you want to cancel order #{{ $order->id }} ({{ $order->pizza_name }})?');" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="status cancel-button">Cancel Order</button>
                                        </form>
                                    @endif
                                </div>

                                <p class="queue-position" data-queue-position @if (! in_array($order->status, \App\Models\Order::ACTIVE_STATUSES, true)) hidden @endif>
                                    @if (in_array($order->status, \App\Models\Order::ACTIVE_STATUSES, true))
                                        Checking active order position…
                                    @else
                                        This order is not in the active queue.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty">
                        <h2>No orders yet</h2>
                        <p>Your pizza orders will appear here after you place them while logged in.</p>
                        <a class="button" href="{{ url('/menu') }}">Browse the Menu</a>
                    </div>
                @endforelse
            </section>
        </div>
    </main>

    <x-customer-footer />

    <script>
        (function () {
            const toggleBtn = document.getElementById('toggleRefreshBtn');
            const refreshBtn = document.getElementById('refreshOrdersBtn');
            const statusText = document.getElementById('refreshStatusText');
            const history = document.getElementById('orderHistory');
            const notification = document.getElementById('orderStatusNotification');
            let pollingEnabled = true;
            let requestInProgress = false;
            let timerId = null;

            const statusIcons = {
                Pending: '⏳',
                Preparing: '👨‍🍳',
                Cooking: '🔥',
                Delivery: '🛵',
                Completed: '✓',
                Cancelled: '✕',
            };

            document.querySelectorAll('[data-order-product-image]').forEach((image) => {
                image.addEventListener('error', function () {
                    image.closest('.order-product-media')?.classList.add('image-failed');
                }, { once: true });
            });

            async function pollOrderStatus(force = false) {
                if ((!pollingEnabled && !force) || (document.hidden && !force) || requestInProgress) return;
                requestInProgress = true;

                try {
                    const response = await fetch(history.dataset.statusUrl, {
                        headers: { Accept: 'application/json' },
                        credentials: 'same-origin',
                    });

                    if (response.status === 401 || response.status === 403 || response.redirected) {
                        pollingEnabled = false;
                        stopPolling();
                        statusText.textContent = 'Your session may have expired. Sign in again to check your orders.';
                        return;
                    }
                    if (!response.ok) throw new Error('Status check failed.');

                    const result = await response.json();
                    if (!Array.isArray(result.orders)) throw new Error('Status response was invalid.');

                    const currentOrders = new Map(result.orders.map((order) => [String(order.id), order]));
                    history.querySelectorAll('[data-order-card]').forEach((card) => {
                        const order = currentOrders.get(card.dataset.orderId);
                        if (!order) {
                            card.remove();
                            return;
                        }

                        const previousStatus = card.dataset.initialStatus;
                        const statusLabel = card.querySelector('[data-status-label]');
                        const statusIcon = card.querySelector('[data-status-icon]');
                        const statusPill = card.querySelector('[data-order-status]');
                        const queuePosition = card.querySelector('[data-queue-position]');

                        if (previousStatus !== order.status) {
                            statusLabel.textContent = order.status;
                            statusIcon.textContent = statusIcons[order.status] || '•';
                            statusPill.classList.toggle('status-completed', order.status === 'Completed');
                            statusPill.classList.toggle('status-cancelled', order.status === 'Cancelled');
                            card.dataset.initialStatus = order.status;

                            const cancelForm = card.querySelector('[data-cancel-order]');
                            if (cancelForm) cancelForm.hidden = order.status !== 'Pending';

                            notification.textContent = `Order #${order.id} status changed to ${order.status}.`;
                            notification.hidden = false;
                        }

                        if (Number.isInteger(order.queue_position) && order.queue_position > 0) {
                            queuePosition.textContent = `Active order position: ${order.queue_position}. This is not a plate or kitchen assignment.`;
                            queuePosition.hidden = false;
                        } else {
                            queuePosition.textContent = 'This order is not in the active queue.';
                            queuePosition.hidden = true;
                        }
                    });

                    if (history.querySelectorAll('[data-order-card]').length === 0 && !history.querySelector('.empty')) {
                        const emptyState = document.createElement('div');
                        emptyState.className = 'empty';
                        const heading = document.createElement('h2');
                        heading.textContent = 'No orders available';
                        const message = document.createElement('p');
                        message.textContent = 'There are no active order records in your order history.';
                        emptyState.append(heading, message);
                        history.append(emptyState);
                    }

                    statusText.textContent = `Last checked at ${new Date().toLocaleTimeString('en-PH', { timeZone: 'Asia/Manila' })} Philippine time.`;
                } catch (_) {
                    statusText.textContent = 'Could not check order status. The next check will retry automatically.';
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
                if (!pollingEnabled || document.hidden) return;
                pollOrderStatus();
                timerId = window.setInterval(pollOrderStatus, 15000);
            }

            if (toggleBtn && statusText) {
                toggleBtn.addEventListener('click', function () {
                    pollingEnabled = !pollingEnabled;
                    toggleBtn.setAttribute('aria-pressed', String(pollingEnabled));
                    toggleBtn.textContent = pollingEnabled ? 'Pause status updates' : 'Resume status updates';
                    statusText.textContent = pollingEnabled
                        ? 'Status checks run every 15 seconds while this page is visible.'
                        : 'Automatic status checks are paused.';

                    if (pollingEnabled) startPolling();
                    else stopPolling();
                });
            }

            if (refreshBtn) refreshBtn.addEventListener('click', function () {
                pollOrderStatus(true);
            });
            document.addEventListener('visibilitychange', function () {
                if (document.hidden) stopPolling();
                else startPolling();
            });
            startPolling();
        })();
    </script>
</body>

</html>
