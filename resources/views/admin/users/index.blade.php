<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manage PapaPriza customer and administrator accounts.">
    <title>User Management - PapaPriza Admin</title>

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
            padding: 22px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-card form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        input[type="search"],
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 10px 14px;
            min-height: 44px;
            border: 1px solid #b57b91;
            border-radius: 10px;
            background: #ffffff;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            min-width: 240px;
            max-width: 100%;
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

        .btn-edit {
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
            padding: 10px 16px;
            min-height: 44px;
            font-size: 14px;
            margin-right: 6px;
        }

        .btn-edit:hover {
            background: #c7d2fe;
            color: #1e1b4b;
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
            align-items: center;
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
        }

        @media (max-width: 768px) {
            .admin-users-table th,
            .admin-users-table td {
                padding: 10px 12px;
                font-size: 14px;
            }

            .admin-users-table th:first-child,
            .admin-users-table td:first-child {
                position: sticky;
                left: 0;
                z-index: 1;
                background: #ffffff;
            }

            .admin-users-table th:first-child {
                background: #fce7ef;
                z-index: 2;
            }

            .admin-users-table th:last-child,
            .admin-users-table td:last-child {
                position: sticky;
                right: 0;
                z-index: 1;
                background: #ffffff;
                box-shadow: -6px 0 8px rgba(74, 48, 56, 0.08);
            }

            .admin-users-table th:last-child {
                background: #fce7ef;
                z-index: 2;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #f4e0e7;
            vertical-align: middle;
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

        .badge-admin {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fce7ef;
            color: #923153;
            border: 1px solid #e5bdcc;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .badge-customer {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #e0f2fe;
            color: #075985;
            border: 1px solid #bae6fd;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .protected-label {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: #4a3038;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 10px;
            background: #fff5f8;
            border: 1px solid #e5bdcc;
        }

        .pagination-container {
            padding: 18px 24px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 10px;
            }

            .admin-header,
            .filter-card {
                padding: 20px;
            }

            input[type="search"],
            input[type="text"] {
                min-width: 0;
                width: 100%;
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
                <h1>User Management</h1>
            </div>

            <x-admin-nav />
        </header>

        <main id="main-content" tabindex="-1">
            @if (session('success'))
                <div class="success-message" role="status" aria-live="polite">
                    <span aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="error-message" role="alert" aria-live="assertive">
                    <span aria-hidden="true">⚠</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="filter-card">
                <search>
                    <form method="GET" action="{{ route('admin.users.index') }}" aria-label="Search users">
                        <label for="user-search" class="visually-hidden">Search by name or email</label>
                        <input id="user-search" type="search" name="search" placeholder="Search by name or email..." value="{{ request('search') }}">
                        <button type="submit">Search</button>
                        @if(request('search'))
                            <a href="{{ route('admin.users.index') }}" class="btn-link btn-secondary">Clear</a>
                        @endif
                    </form>
                </search>

                <a href="{{ route('admin.users.create') }}" class="btn-link">
                    <span aria-hidden="true">＋</span>&nbsp;Create New User
                </a>
            </div>

            <section class="table-wrapper" aria-label="Registered Users" aria-describedby="users-table-scroll-hint">
                <p class="table-scroll-hint" id="users-table-scroll-hint">On smaller screens, scroll horizontally to review account details and reach the row actions.</p>
                <table class="admin-users-table">
                    <caption class="visually-hidden">Registered PapaPriza user accounts</caption>
                    <thead>
                        <tr>
                            <th scope="col" style="width: 70px;">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col" style="width: 130px;">Role</th>
                            <th scope="col" style="width: 140px;">Total Orders</th>
                            <th scope="col" style="width: 190px;">Registered Date</th>
                            <th scope="col" style="width: 210px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if(strtolower((string) $user->email) === strtolower((string) config('app.admin_email')))
                                    <span class="badge-admin">★ Admin</span>
                                @else
                                    <span class="badge-customer">Customer</span>
                                @endif
                            </td>
                            <td>
                                <strong style="color: #a83f68;">{{ $user->orders_count }}</strong> orders
                            </td>
                            <td>{{ $user->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-link btn-edit">Edit</a>

                                @if(strtolower((string) $user->email) === strtolower((string) config('app.admin_email')) || $user->id === Auth::id())
                                    <span class="protected-label" title="Admin account cannot be deleted">
                                        <span aria-hidden="true">🔒</span> Protected
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete user {{ $user->name }} ({{ $user->email }})? Their past orders will be preserved.');"
                                          style="display: inline-block; margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #6b3f4c;">
                                No users found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($users->hasPages())
                    <div class="pagination-container">
                        {{ $users->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>

</html>
