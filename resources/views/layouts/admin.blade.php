<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
</head>
<body style="margin:0;padding:20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#0a0a0a;color:#fff;">

    <div style="max-width:1200px;margin:0 auto;">
        <!-- Header -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;padding-bottom:20px;border-bottom:1px solid #333;">
            <div style="font-size:24px;font-weight:bold;">Admin<span style="color:#3b82f6;">Panel</span></div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                <a href="{{ route('admin.dashboard') }}" style="padding:8px 16px;background:#222;border-radius:6px;text-decoration:none;color:#ccc;{{ request()->routeIs('admin.dashboard') ? 'background:#3b82f6;color:#fff;' : '' }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" style="padding:8px 16px;background:#222;border-radius:6px;text-decoration:none;color:#ccc;{{ request()->routeIs('admin.products.*') ? 'background:#3b82f6;color:#fff;' : '' }}">Products</a>
                <a href="{{ route('admin.categories.index') }}" style="padding:8px 16px;background:#222;border-radius:6px;text-decoration:none;color:#ccc;{{ request()->routeIs('admin.categories.*') ? 'background:#3b82f6;color:#fff;' : '' }}">Categories</a>
                <a href="{{ route('admin.transactions.index') }}" style="padding:8px 16px;background:#222;border-radius:6px;text-decoration:none;color:#ccc;{{ request()->routeIs('admin.transactions.*') ? 'background:#3b82f6;color:#fff;' : '' }}">Transactions</a>
                <a href="{{ route('admin.users.index') }}" style="padding:8px 16px;background:#222;border-radius:6px;text-decoration:none;color:#ccc;{{ request()->routeIs('admin.users.*') ? 'background:#3b82f6;color:#fff;' : '' }}">Users</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;margin-left:8px;">
                    @csrf
                    <button type="submit" style="padding:8px 16px;border:none;border-radius:6px;background:#444;color:#fff;cursor:pointer;">Logout</button>
                </form>
            </div>
        </div>

        <!-- Content -->
        <div style="background:#111;padding:25px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.3);">
            @if(session('success'))
                <div style="padding:15px;border-radius:6px;margin-bottom:20px;background:#10b98120;border:1px solid #10b98140;color:#10b981;">{{ session('success') }}</div>
            @endif
            
            @if(session('error'))
                <div style="padding:15px;border-radius:6px;margin-bottom:20px;background:#ef444420;border:1px solid #ef444440;color:#ef4444;">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>

        <!-- Table example inline style -->
        <table style="width:100%;border-collapse:collapse;margin-top:20px;">
            <thead>
                <tr>
                    <th style="padding:12px;text-align:left;border-bottom:1px solid #333;background:#222;font-weight:600;">Column 1</th>
                    <th style="padding:12px;text-align:left;border-bottom:1px solid #333;background:#222;font-weight:600;">Column 2</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding:12px;text-align:left;border-bottom:1px solid #333;">Data 1</td>
                    <td style="padding:12px;text-align:left;border-bottom:1px solid #333;">Data 2</td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>
