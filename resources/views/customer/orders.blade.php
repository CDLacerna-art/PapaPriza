<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            background: #fff5f8;
            color: #4a3038;
            font-family: 'Poppins', sans-serif;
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
            font-family: 'Playfair Display', serif;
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

        .refresh-btn {
            min-height: 44px;
            padding: 8px 16px;
            border-radius: 22px;
            border: 1px solid #d85b87;
            background: #ffffff;
            color: #6b3f4c;
            font-family: 'Poppins', sans-serif;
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
            font-family: 'Poppins', sans-serif;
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

                    <form method="POST" action="{{ route('customer.logout') }}" style="margin: 0;">
                        @csrf
                        <button class="button" style="margin-top: 0;" type="submit">Log Out</button>
                    </form>
                </div>

                <p>Welcome, <strong>{{ Auth::user()->name }}</strong>!</p>
                <p id="refreshStatusText">
                    Auto-refresh is active (every 15 seconds). Last updated at {{ now()->timezone('Asia/Manila')->format('h:i:s A') }}.
                </p>

                <div class="orders-actions">
                    <a class="orders-link" href="{{ url('/menu') }}">Order more pizza</a>
                    <a class="orders-link" href="{{ route('customer.orders') }}">Refresh Now</a>
                    <button
                        type="button"
                        id="toggleRefreshBtn"
                        class="refresh-btn"
                        aria-pressed="false"
                    >
                        Pause Auto-Refresh
                    </button>
                </div>
            </section>

            <section aria-label="Order History">
                @forelse ($orders as $order)
                    @php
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
                    <article class="order">
                        <h2>{{ $order->pizza_name }}</h2>

                        <p><strong>Order number:</strong> #{{ $order->id }}</p>
                        <p><strong>Price:</strong> ₱{{ number_format($order->pizza_price, 2) }}</p>
                        <p><strong>Ordered on:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>

                        <p><strong>Current status:</strong></p>

                        <div class="status-row">
                            <span class="status {{ $statusClass }}">
                                <span aria-hidden="true">{{ $icon }}</span>
                                <span>{{ $order->status }}</span>
                            </span>

                            @if ($order->status === 'Pending')
                                <form method="POST" action="{{ route('customer.orders.cancel', $order) }}"
                                    onsubmit="return confirm('Are you sure you want to cancel order #{{ $order->id }} ({{ $order->pizza_name }})?');" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="status cancel-button">Cancel Order</button>
                                </form>
                            @endif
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
            const statusText = document.getElementById('refreshStatusText');
            let autoRefreshEnabled = true;
            let timerId = null;

            function scheduleRefresh() {
                if (timerId) clearInterval(timerId);
                if (!autoRefreshEnabled) return;

                timerId = setInterval(function () {
                    if (!document.hidden && autoRefreshEnabled) {
                        window.location.reload();
                    }
                }, 15000);
            }

            if (toggleBtn && statusText) {
                toggleBtn.addEventListener('click', function () {
                    autoRefreshEnabled = !autoRefreshEnabled;
                    toggleBtn.setAttribute('aria-pressed', String(!autoRefreshEnabled));
                    toggleBtn.textContent = autoRefreshEnabled
                        ? 'Pause Auto-Refresh'
                        : 'Resume Auto-Refresh';
                    statusText.textContent = autoRefreshEnabled
                        ? 'Auto-refresh is active (every 15 seconds).'
                        : 'Auto-refresh is paused. Use "Refresh Now" to check for updates.';

                    if (autoRefreshEnabled) {
                        scheduleRefresh();
                    } else if (timerId) {
                        clearInterval(timerId);
                    }
                });
            }

            scheduleRefresh();
        })();
    </script>
</body>

</html>
