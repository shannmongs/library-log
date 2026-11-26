<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library Log')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* Change these colors to restyle everything */
        :root {
            --brand: #4338ca;
            --brand-dark: #312e81;
            --bg: #f3f4fb;
        }

        body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: #1e293b; }
        h1, h2, h3, .h3, .h4, .h5, .navbar-brand { font-family: 'Playfair Display', Georgia, serif; }

        /* Navbar */
        .app-nav { background: linear-gradient(135deg, var(--brand-dark), var(--brand)); box-shadow: 0 4px 20px rgba(49, 46, 129, .3); }
        .app-nav .container { flex-wrap: wrap; gap: .5rem; }
        .app-nav .navbar-brand { color: #fff; font-weight: 700; }
        .app-nav .navbar-nav { flex-direction: row; flex-wrap: wrap; gap: .25rem; }
        .app-nav .nav-link { color: rgba(255, 255, 255, .8); font-weight: 500; border-radius: 999px; padding: .4rem 1rem; }
        .app-nav .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .15); }
        .app-nav .nav-link.active { color: var(--brand-dark); background: #fff; }

        /* Cards, tables, buttons, badges, forms */
        .card { border: 0; border-radius: 16px; box-shadow: 0 8px 30px rgba(15, 23, 42, .07); }

        .table-responsive { background: #fff; border-radius: 16px; box-shadow: 0 8px 30px rgba(15, 23, 42, .07); overflow: hidden; }
        .table { --bs-table-striped-bg: #f8f9ff; margin-bottom: 0; }
        .table > thead.table-dark { --bs-table-bg: var(--brand-dark); --bs-table-border-color: var(--brand-dark); text-transform: uppercase; font-size: .78rem; letter-spacing: .06em; }
        .table > :not(caption) > * > * { padding: .85rem 1rem; }
        .table-bordered > :not(caption) > * { border-width: 0; }
        .table-bordered > :not(caption) > * > * { border-width: 0 0 1px 0; border-color: #eef0f6; }
        .table-danger > td:first-child { box-shadow: inset 4px 0 0 #ef4444; }

        .btn { border-radius: 999px; font-weight: 600; }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .btn-group { gap: .4rem; }
        .btn-group > .btn { border-radius: 999px !important; margin-left: 0 !important; }

        .badge { border-radius: 999px; padding: .45em .85em; font-weight: 600; }

        .form-control, .form-select { border-radius: 12px; padding: .65rem .9rem; border-color: #dfe3f0; }
        .form-control:focus, .form-select:focus { border-color: #6366f1; box-shadow: 0 0 0 .25rem rgba(99, 102, 241, .18); }
        .form-label { font-weight: 600; }

        .alert { border: 0; border-radius: 14px; box-shadow: 0 6px 20px rgba(15, 23, 42, .08); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand app-nav mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}"><i class="bi bi-book-half me-2"></i>Library Log</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}"><i class="bi bi-journals me-1"></i>Books</a>
            <a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}" href="{{ route('borrowings.create') }}"><i class="bi bi-arrow-left-right me-1"></i>Borrow a Book</a>
            <a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}" href="{{ route('borrowings.index') }}"><i class="bi bi-clock-history me-1"></i>Borrowing Log</a>
        </div>
    </div>
</nav>

<main class="container pb-5">
    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>