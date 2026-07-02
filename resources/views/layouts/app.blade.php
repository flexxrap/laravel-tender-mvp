<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Tender MVP') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; background: #f4f5f7; color: #1f2430; }
        nav { background: #1f2430; color: #fff; padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 1rem; }
        nav a { color: #cfd6e4; text-decoration: none; }
        nav a:hover { color: #fff; }
        nav .spacer { flex: 1; }
        main { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.25rem 1.5rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .btn { display: inline-block; padding: 0.45rem 0.9rem; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; font-size: 0.9rem; background: #2f6fed; color: #fff; }
        .btn.secondary { background: #e4e7ee; color: #1f2430; }
        .btn.danger { background: #d64545; }
        .btn.success { background: #2e9e5b; }
        label { display: block; margin: 0.75rem 0 0.25rem; font-weight: 600; font-size: 0.9rem; }
        input, textarea, select { width: 100%; padding: 0.5rem; border: 1px solid #c9cfda; border-radius: 6px; font: inherit; }
        .error { color: #d64545; font-size: 0.85rem; margin-top: 0.25rem; }
        .flash { background: #e2f4e8; border: 1px solid #2e9e5b; padding: 0.6rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .badge { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .badge.open { background: #e2f4e8; color: #2e9e5b; }
        .badge.closed { background: #e4e7ee; color: #5b6270; }
        .badge.cancelled, .badge.rejected { background: #fbe4e4; color: #d64545; }
        .badge.pending { background: #fdf3dd; color: #b07d18; }
        .badge.accepted { background: #e2f4e8; color: #2e9e5b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.5rem 0.6rem; border-bottom: 1px solid #e4e7ee; font-size: 0.92rem; }
        h1 { font-size: 1.4rem; }
        .muted { color: #5b6270; font-size: 0.85rem; }
        form.inline { display: inline; }
    </style>
</head>
<body>
<nav>
    <strong>Tender MVP</strong>
    @auth
        <a href="{{ route('requests.index') }}">Requests</a>
        @if (auth()->user()->isClient())
            <a href="{{ route('requests.create') }}">New request</a>
        @endif
        <span class="spacer"></span>
        <span class="muted">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="btn secondary">Log out</button>
        </form>
    @else
        <span class="spacer"></span>
        <a href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
<main>
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
