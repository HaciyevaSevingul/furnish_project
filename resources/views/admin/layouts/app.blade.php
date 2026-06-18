<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 240px; background: #1e2a3a; color: #cdd6e0; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-brand { padding: 1.25rem 1.5rem; font-size: 1.15rem; font-weight: 700; color: #fff; border-bottom: 1px solid #2c3e50; letter-spacing: .5px; }
        .sidebar-brand span { color: #4e9af1; }
        .sidebar-nav { flex: 1; padding: 1rem 0; }
        .nav-group-label { font-size: .68rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: #6b7f94; padding: .5rem 1.5rem .25rem; }
        .sidebar-nav a { display: flex; align-items: center; gap: .65rem; padding: .6rem 1.5rem; color: #a8b8c8; text-decoration: none; font-size: .875rem; transition: background .15s, color .15s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: #2c3e50; color: #fff; }
        .sidebar-nav a svg { width: 16px; height: 16px; flex-shrink: 0; }
        /* Düymə stili */
.btn { padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; display: inline-block; cursor: pointer; border: none; }
.btn-primary { background: #3b82f6; color: white; }
.btn-secondary { background: #64748b; color: white; }
.btn-danger { background: #ef4444; color: white; }
.btn-sm { padding: 3px 8px; font-size: 12px; }
        
        /* Main & Table */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #fff; padding: .875rem 1.75rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; }
        .content { flex: 1; padding: 1.75rem; }
        .table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #ddd; margin-top: 1rem; }
        .table th, .table td { padding: 12px; border: 1px solid #eee; text-align: left; }
        .table th { background: #f8fafc; }
        
        /* Alert */
        .alert { padding: .75rem 1rem; border-radius: 6px; font-size: .875rem; margin-bottom: 1.25rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }


        /* Cədvəl üçün əsas stil */
.table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-top: 1rem; 
    background: #fff; 
    border: 1px solid #e2e8f0; 
}
.table th, .table td { 
    padding: 12px; 
    border-bottom: 1px solid #e2e8f0; 
    text-align: left; 
}
.table th { background: #f8fafc; color: #4a5568; }

/* Status üçün Badge stili */
.badge { 
    padding: 4px 8px; 
    border-radius: 999px; 
    font-size: 0.75rem; 
    font-weight: 600; 
}
.badge-success { background: #d1fae5; color: #065f46; }
.badge-warning { background: #fef3c7; color: #92400e; }

/* Düymələr */
.btn { padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.8rem; }
.btn-primary { background: #3b82f6; color: white; }
.btn-secondary { background: #64748b; color: white; }
.btn-danger { background: #ef4444; color: white; }
.btn-sm { padding: 4px 8px; font-size: 0.7rem; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand"><span>HR</span>Hunt Admin</div>
    <nav class="sidebar-nav">
        <div class="nav-group-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="nav-group-label">Manage</div>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
        <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">Posts</a>
        <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">Contacts</a>

        <div class="nav-group-label">System</div>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
        <a href="{{ route('admin.teams.index') }}" class="{{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">Team</a>
    <a href="{{ route('admin.newsletters.index') }}">Newsletter</a>
    <a href="{{ route('admin.testimonial.index') }}" >testimonial</a>

    </nav>
</aside>

<div class="main">
    <div class="topbar">
        <h1>@yield('page-title', 'Dashboard')</h1>
        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>
    <div class="content">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @yield('content')
    </div>
</div>

</body>
</html>