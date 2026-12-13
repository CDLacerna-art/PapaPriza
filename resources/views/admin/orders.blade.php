<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manage PapaPriza orders and review order, daily sales, and product reports.">
    <title>Admin Orders &amp; Reports - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            padding: 32px 20px;
            background: #fff5f8;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            line-height: 1.6;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .admin-header,
        .order-summary,
        .table-wrapper,
        .reports-container {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(107, 63, 76, 0.08);
            margin-bottom: 24px;
        }

        .admin-header {
            padding: 26px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        h1,
        h2,
        h3 {
            color: #a83f68;
        }

        h1 {
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(1.75rem, 3.2vw, 2.25rem);
            margin: 8px 0 0;
        }

        h2 {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 26px;
            margin-top: 0;
            margin-bottom: 14px;
        }

        h3 {
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 14px;
        }

        .back-link {
            color: #923153;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 4px 0;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #6b3f4c;
            text-decoration: underline;
        }

        .order-summary {
            padding: 24px 28px;
            display: flex;
            gap: 32px;
            align-items: center;
            flex-wrap: wrap;
        }

        .order-summary h2 {
            margin: 0;
            font-size: 20px;
        }

        .order-summary p {
            margin: 0;
            font-weight: 600;
            color: #4a3038;
        }

        .success-message {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #e8f7eb;
            color: #1e5b2c;
            border: 1px solid #9bd8a9;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .error-message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #fde8e8;
            color: #8a1c13;
            border: 1px solid #f5b5b5;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            color: #4a3038;
        }

        .pagination-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 8px 14px;
            border: 1px solid #923153;
            border-radius: 10px;
            color: #6b203f;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination-links a:hover {
            background: #fce7ef;
        }

        .status-readonly {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 8px 14px;
            border: 1px solid #d7c3ca;
            border-radius: 10px;
            background: #f8f2f4;
            color: #4a3038;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1080px;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #f4e0e7;
            vertical-align: top;
        }

        th {
            background: #fce7ef;
            color: #6b3f4c;
            font-weight: 700;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        select,
        input[type="date"] {
            padding: 10px 12px;
            min-height: 44px;
            border: 1px solid #b57b91;
            border-radius: 10px;
            background: #ffffff;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 15px;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            margin: 0;
        }

        .cancelled-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 20px;
            background: #fde8e8;
            border: 1px solid #f5b5b5;
            color: #8a1c13;
            font-weight: 700;
            font-size: 14px;
        }

        button,
        .btn-link {
            padding: 10px 18px;
            min-height: 44px;
            min-width: 44px;
            border: none;
            border-radius: 25px;
            background: #a83f68;
            color: #ffffff;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        button:hover,
        .btn-link:hover {
            background: #8f3257;
            color: #ffffff;
        }

        .btn-secondary {
            background: #fce7ef;
            color: #6b3f4c;
            border: 1px solid #e5bdcc;
        }

        .btn-secondary:hover {
            background: #f4d0de;
            color: #4a3038;
        }

        .btn-danger {
            background: #fde8e8;
            color: #8a1c13;
            border: 1px solid #f5b5b5;
            padding: 10px 16px;
            min-height: 44px;
            font-size: 14px;
        }

        .btn-danger:hover {
            background: #8a1c13;
            color: #ffffff;
        }

        /* REPORTS STYLING */
        .reports-container {
            padding: 28px;
        }

        .reports-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
            border-bottom: 2px solid #fce7ef;
            padding-bottom: 16px;
        }

        .reports-subtitle {
            margin: 0;
            color: #6b3f4c;
            font-size: 15px;
        }

        .reports-filter-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            background: #fff5f8;
            padding: 16px 20px;
            border-radius: 14px;
        }

        .filter-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 600;
            color: #4a3038;
        }

        .report-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .report-card {
            background: #fff5f8;
            padding: 22px;
            border-radius: 16px;
            border: 1px solid #f7d5e1;
            box-shadow: 0 4px 15px rgba(107, 63, 76, 0.04);
        }

        .report-card-title {
            font-size: 14px;
            font-weight: 700;
            color: #6b3f4c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 8px 0;
        }

        .report-card-value {
            font-size: 30px;
            font-weight: 700;
            color: #a83f68;
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
        }

        .report-note {
            font-size: 14px;
            color: #6b3f4c;
            margin-top: 8px;
            margin-bottom: 24px;
            font-style: italic;
        }

        .reports-tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr));
            gap: 24px;
        }

        .report-table-box {
            background: #ffffff;
            border: 1px solid #f4e0e7;
            border-radius: 14px;
            padding: 20px;
            overflow-x: auto;
        }

        .report-table-box table {
            min-width: 100%;
        }

        .report-table-box th,
        .report-table-box td {
            padding: 12px 14px;
            font-size: 15px;
        }

        .report-meta-print {
            display: none;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #ddd;
            color: #333;
            font-size: 13px;
        }

        /* PRINT STYLESHEET */
        @media print {
            body {
                background: white !important;
                color: black !important;
                padding: 15px !important;
                font-family: Arial, sans-serif !important;
            }

            .admin-container {
                max-width: 100% !important;
                margin: 0 !important;
            }

            .skip-link,
            .back-link,
            .admin-nav-actions,
            .order-summary,
            .table-wrapper,
            .reports-filter-form,
            .btn-print,
            .success-message,
            .error-message,
            button,
            form {
                display: none !important;
            }

            .admin-header {
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 0 10px 0 !important;
                border-bottom: 2px solid #333 !important;
                margin-bottom: 15px !important;
            }

            .admin-header h1 {
                font-size: 26px !important;
                color: black !important;
                margin: 0 !important;
            }

            .report-meta-print {
                display: block !important;
            }

            .reports-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                margin-bottom: 0 !important;
            }

            .reports-header h2 {
                color: black !important;
                font-size: 20px !important;
            }

            .report-cards-grid {
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 10px !important;
                margin-bottom: 20px !important;
            }

            .report-card {
                background: #f9f9f9 !important;
                border: 1px solid #ccc !important;
                padding: 12px !important;
                box-shadow: none !important;
            }

            .report-card-title {
                color: #333 !important;
                font-size: 11px !important;
            }

            .report-card-value {
                color: black !important;
                font-size: 22px !important;
            }

            .reports-tables-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }

            .report-table-box {
                border: 1px solid #bbb !important;
                padding: 10px !important;
                page-break-inside: avoid !important;
            }

            table {
                width: 100% !important;
                min-width: 100% !important;
                border-collapse: collapse !important;
                page-break-inside: avoid !important;
            }

            th {
                background: #eee !important;
                color: black !important;
                border-bottom: 2px solid #666 !important;
            }

            td {
                border-bottom: 1px solid #ddd !important;
                color: black !important;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 18px 10px;
            }

            .admin-header,
            .reports-container {
                padding: 20px;
            }

            .reports-tables-grid {
                grid-template-columns: 1fr;
            }

            .admin-orders-table th,
            .admin-orders-table td {
                padding: 10px 12px;
                font-size: 14px;
            }

            .admin-orders-table th:first-child,
            .admin-orders-table td:first-child {
                position: sticky;
                left: 0;
                z-index: 1;
                background: #ffffff;
            }

            .admin-orders-table th:first-child {
                background: #fce7ef;
                z-index: 2;
            }

            .admin-orders-table th:last-child,
            .admin-orders-table td:last-child {
                position: sticky;
                right: 0;
                z-index: 1;
                background: #ffffff;
                box-shadow: -6px 0 8px rgba(74, 48, 56, 0.08);
            }

            .admin-orders-table th:last-child {
                background: #fce7ef;
                z-index: 2;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <div class="admin-container">
        <header class="admin-header">
            <div>
                <a class="back-link" href="{{ url('/') }}">← Back to Home</a>
                <h1>PapaPriza Admin Orders &amp; Reports</h1>
            </div>

            <x-admin-nav />
        </header>

        {{-- Meta info shown ONLY in print preview --}}
        <div class="report-meta-print">
            <p><strong>PapaPriza Management Report</strong></p>
            <p>Generated on: {{ now()->timezone('Asia/Manila')->format('F d, Y h:i:s A') }} (PHT)</p>
            <p>Date Range Filter:
                @if($fromDate || $toDate)
                    {{ $fromDate ? 'From ' . \Carbon\Carbon::parse($fromDate)->format('M d, Y') : 'Start' }}
                    to
                    {{ $toDate ? \Carbon\Carbon::parse($toDate)->format('M d, Y') : 'Present' }}
                @else
                    All Available Records (Last 14 Days daily trend)
                @endif
            </p>
        </div>

        <main id="main-content" tabindex="-1">
            @if (session('success'))
                <div class="success-message" role="status" aria-live="polite">
                    <span aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message" role="alert" aria-live="assertive">
                    <span aria-hidden="true">⚠</span>
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="order-summary" aria-label="Order Totals">
                <h2>Total Orders: {{ number_format($reports['total_orders']) }}</h2>
                <p>
                    Pending Orders:
                    {{ number_format($pendingOrders) }}
                </p>
                <p>Showing {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} of {{ number_format($orders->total()) }} filtered orders</p>
            </section>

            <!-- ORDERS MANAGEMENT TABLE -->
            <section class="table-wrapper" aria-label="Incoming Orders" aria-describedby="orders-table-scroll-hint">
                <p class="table-scroll-hint" id="orders-table-scroll-hint">On smaller screens, scroll horizontally to view order details. Actions stay visible at the right.</p>
                <table class="admin-orders-table">
                    <caption class="visually-hidden">Customer pizza orders management table</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Email</th>
                            <th scope="col">Address</th>
                            <th scope="col">Pizza</th>
                            <th scope="col">Price</th>
                            <th scope="col">Message</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->address }}</td>
                            <td>{{ $order->pizza_name }}</td>
                            <td>₱{{ number_format($order->pizza_price, 2) }}</td>
                            <td>{{ $order->message }}</td>
                            <td>
                                @if ($order->status === 'Cancelled')
                                    <span class="cancelled-badge">
                                        <span aria-hidden="true">✕</span>
                                        <span>Cancelled</span>
                                    </span>
                                @else
                                    <form method="POST"
                                        class="status-form"
                                        action="{{ route('admin.orders.updateStatus', $order->id) }}">
                                        @csrf

                                        @php
                                            $availableStatuses = array_merge(
                                                [$order->status],
                                                \App\Models\Order::ADMIN_STATUS_TRANSITIONS[$order->status] ?? []
                                            );
                                        @endphp
                                        @if (count($availableStatuses) > 1)
                                            <label for="status-{{ $order->id }}" class="visually-hidden">
                                                Order #{{ $order->id }} status
                                            </label>
                                            <select id="status-{{ $order->id }}" name="status">
                                                @foreach ($availableStatuses as $availableStatus)
                                                    <option value="{{ $availableStatus }}" {{ $order->status === $availableStatus ? 'selected' : '' }}>{{ $availableStatus }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit">Save Status</button>
                                        @else
                                            <span class="status-readonly">{{ $order->status }}</span>
                                        @endif
                                    </form>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}"
                                    onsubmit="return confirm('Are you sure you want to delete order #{{ $order->id }} ({{ $order->pizza_name }} for {{ $order->customer_name }})?');"
                                    style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 30px;">No orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($orders->hasPages())
                    <nav class="pagination-links" aria-label="Order list pages">
                        @if ($orders->previousPageUrl())
                            <a href="{{ $orders->previousPageUrl() }}">Previous orders</a>
                        @else
                            <span></span>
                        @endif
                        <span>Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
                        @if ($orders->nextPageUrl())
                            <a href="{{ $orders->nextPageUrl() }}">Next orders</a>
                        @else
                            <span></span>
                        @endif
                    </nav>
                @endif
            </section>

            <!-- READ-ONLY REPORTS MODULE -->
            <section class="reports-container" aria-labelledby="reports-heading">
                <div class="reports-header">
                    <div>
                        <h2 id="reports-heading">Reports</h2>
                        <p class="reports-subtitle">Business metrics, daily sales performance, and most ordered items.</p>
                    </div>
                    <button type="button" class="btn-link btn-print" onclick="window.print()">
                        <span aria-hidden="true">🖨️</span>&nbsp;Print Report
                    </button>
                </div>

                <!-- Date Range Filter Form -->
                <search>
                    <form method="GET" action="{{ route('admin.orders') }}" class="reports-filter-form" aria-label="Filter report date range">
                        <div class="filter-item">
                            <label for="from">From Date:</label>
                            <input type="date" id="from" name="from" value="{{ request('from', $fromDate) }}">
                        </div>

                        <div class="filter-item">
                            <label for="to">To Date:</label>
                            <input type="date" id="to" name="to" value="{{ request('to', $toDate) }}">
                        </div>

                        <button type="submit">Filter Range</button>

                        @if(request('from') || request('to'))
                            <a href="{{ route('admin.orders') }}" class="btn-link btn-secondary">Reset Range</a>
                        @endif
                    </form>
                </search>

                <!-- Summary Cards -->
                <div class="report-cards-grid">
                    <div class="report-card">
                        <p class="report-card-title">Total Orders</p>
                        <p class="report-card-value">{{ number_format($reports['total_orders']) }}</p>
                    </div>

                    <div class="report-card">
                        <p class="report-card-title">Total Sales</p>
                        <p class="report-card-value">₱{{ number_format($reports['total_sales'], 2) }}</p>
                    </div>

                    <div class="report-card">
                        <p class="report-card-title">Completed Orders</p>
                        <p class="report-card-value">{{ number_format($reports['status_counts']['Completed'] ?? 0) }}</p>
                    </div>

                    <div class="report-card">
                        <p class="report-card-title">Cancelled Orders</p>
                        <p class="report-card-value">{{ number_format($reports['status_counts']['Cancelled'] ?? 0) }}</p>
                    </div>
                </div>

                <p class="report-note">* Note: Cancelled orders are not counted in total sales.</p>

                <!-- Reports Tables Grid -->
                <div class="reports-tables-grid">
                    <!-- Orders Per Day Table -->
                    <div class="report-table-box">
                        <h3>Orders Per Day</h3>
                        <table>
                            <caption class="visually-hidden">Orders and sales grouped by date</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Date</th>
                                    <th scope="col">Orders</th>
                                    <th scope="col">Sales</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reports['orders_per_day'] as $day)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($day->order_date)->format('M d, Y (D)') }}</td>
                                    <td><strong>{{ $day->total_orders }}</strong></td>
                                    <td>₱{{ number_format($day->total_sales, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #6b3f4c; padding: 20px;">
                                        No sales data recorded for this date range.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Top 5 Items Table -->
                    <div class="report-table-box">
                        <h3>Most Ordered Items (Top 5)</h3>
                        <table>
                            <caption class="visually-hidden">Top five pizzas by non-deleted order count, including cancelled orders; sales excludes cancelled orders</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Pizza</th>
                                    <th scope="col">Orders, including cancelled</th>
                                    <th scope="col">Sales, excluding cancelled</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reports['top_items'] as $item)
                                <tr>
                                    <td><strong>{{ $item->pizza_name }}</strong></td>
                                    <td>{{ $item->order_count }}</td>
                                    <td>₱{{ number_format($item->total_sales, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #6b3f4c; padding: 20px;">
                                        No menu items sold in this period.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>
