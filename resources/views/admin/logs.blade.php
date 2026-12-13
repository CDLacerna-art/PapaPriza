<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Review the PapaPriza administrator activity log.">
    <title>Activity Logs - PapaPriza Admin</title>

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
        .filter-card,
        .table-wrapper {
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

        h1 {
            color: #a83f68;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(1.75rem, 3.2vw, 2.25rem);
            margin: 8px 0 0;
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

        .filter-card {
            display: block;
            padding: 22px 28px;
        }

        .filter-card form {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            width: 100%;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        label {
            font-weight: 600;
            font-size: 15px;
            color: #4a3038;
        }

        select {
            padding: 10px 14px;
            min-height: 44px;
            border: 1px solid #b57b91;
            border-radius: 10px;
            background: #ffffff;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 15px;
        }

        button,
        .btn-reset {
            padding: 10px 20px;
            min-height: 44px;
            min-width: 44px;
            border: none;
            border-radius: 25px;
            background: #a83f68;
            color: #ffffff;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        button:hover,
        .btn-reset:hover {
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

        .table-wrapper {
            overflow-x: auto;
            padding-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        @media (max-width: 768px) {
            .admin-logs-table th,
            .admin-logs-table td {
                padding: 10px 12px;
                font-size: 14px;
            }

            .admin-logs-table th:first-child,
            .admin-logs-table td:first-child {
                position: sticky;
                left: 0;
                z-index: 1;
                background: #ffffff;
            }

            .admin-logs-table th:first-child {
                background: #fce7ef;
                z-index: 2;
            }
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

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            border: 1px solid transparent;
        }

        .badge-module {
            background: #f1e2e8;
            color: #4a3038;
            border-color: #d8bcc7;
        }

        .badge-action-created,
        .badge-action-login,
        .badge-action-register {
            background: #e7f6ec;
            color: #1e5b2c;
            border-color: #9bd8a9;
        }

        .badge-action-updated {
            background: #fff3cd;
            color: #664d03;
            border-color: #e6cc80;
        }

        .badge-action-cancelled,
        .badge-action-deleted,
        .badge-action-logout {
            background: #fde8e8;
            color: #8a1c13;
            border-color: #f5b5b5;
        }

        .user-meta-id {
            font-size: 13px;
            color: #6b3f4c;
            display: block;
        }

        .pagination-container {
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-container nav svg {
            width: 18px;
            height: 18px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 10px;
            }

            .admin-header,
            .filter-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <div class="admin-container">
        <header class="admin-header">
            <div>
                <a class="back-link" href="{{ route('admin.orders') }}">← Back to Orders</a>
                <h1>Activity Logs &amp; Audit Trail</h1>
            </div>

            <x-admin-nav />
        </header>

        <main id="main-content" tabindex="-1">
            <search class="filter-card">
                <form method="GET" action="{{ route('admin.logs') }}" aria-label="Filter activity logs">
                    <div class="filter-group">
                        <label for="module">Module:</label>
                        <select name="module" id="module">
                            <option value="">All Modules</option>
                            @foreach ($modules as $mod)
                                <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>
                                    {{ $mod }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="action">Action:</label>
                        <select name="action" id="action">
                            <option value="">All Actions</option>
                            @foreach ($actions as $act)
                                <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>
                                    {{ ucfirst($act) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit">Apply Filter</button>

                    @if(request('module') || request('action'))
                        <a href="{{ route('admin.logs') }}" class="btn-reset btn-secondary">Clear Filter</a>
                    @endif
                </form>
            </search>

            <section class="table-wrapper" aria-label="Activity Log Entries" aria-describedby="activity-table-scroll-hint">
                <p class="table-scroll-hint" id="activity-table-scroll-hint">On smaller screens, scroll horizontally to review the complete activity details.</p>
                <table class="admin-logs-table">
                    <caption class="visually-hidden">System activity logs and audit trail</caption>
                    <thead>
                        <tr>
                            <th scope="col" style="width: 70px;">ID</th>
                            <th scope="col">User</th>
                            <th scope="col" style="width: 130px;">Module</th>
                            <th scope="col" style="width: 140px;">Action</th>
                            <th scope="col">Description</th>
                            <th scope="col" style="width: 130px;">IP Address</th>
                            <th scope="col" style="width: 200px;">Date &amp; Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($logs as $log)
                        @php
                            $actLower = strtolower($log->action);
                            $actIcon = match ($actLower) {
                                'created', 'login', 'register' => '✓',
                                'updated' => '↻',
                                'cancelled', 'deleted', 'logout' => '✕',
                                default => '•',
                            };
                        @endphp
                        <tr>
                            <td>#{{ $log->id }}</td>
                            <td>
                                <strong>{{ $log->user_name }}</strong>
                                @if($log->user_id)
                                    <span class="user-meta-id">User ID: {{ $log->user_id }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-module">{{ $log->module }}</span>
                            </td>
                            <td>
                                <span class="badge badge-action-{{ $actLower }}">
                                    <span aria-hidden="true">{{ $actIcon }}</span>
                                    <span>{{ ucfirst($log->action) }}</span>
                                </span>
                            </td>
                            <td>{{ $log->description }}</td>
                            <td style="font-family: monospace; font-size: 14px;">{{ $log->ip_address ?? 'N/A' }}</td>
                            <td>{{ $log->created_at->format('M d, Y h:i:s A') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #6b3f4c;">
                                No activity logs recorded yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($logs->hasPages())
                    <div class="pagination-container">
                        {{ $logs->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>

</html>
