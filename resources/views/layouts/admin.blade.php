<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LP System</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/principal/admin.css') }}">
</head>
<body>

    {{-- ── SIDEBAR ── --}}
    <div class="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-mark">
                <div class="sb-icon">
                    <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 4L6 18v4h4v28h-4v6h52v-6h-4V22h4v-4L32 4zm0 6.4L50 20H14L32 10.4zM20 22h24v28H20V22zm-6 0h4v28h-4V22zm36 0h-4v28h4V22z"/>
                    </svg>
                </div>
                <div>
                    <div class="sb-name">LP System</div>
                    <div class="sb-sub">Lesson Plan Portal</div>
                </div>
            </div>
        </div>

        <div class="sb-section">
            <div class="sb-section-label">Principal</div>
            {{-- Updated to use the 'dashboard' name we set in web.php --}}
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
                Dashboard
            </a>
        </div>

        <div class="sb-footer">
            {{-- 1. Display Logged-in Username --}}
            <div class="sb-user">
                <div class="sb-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div class="sb-user-info">
                    <div class="sb-user-name">{{ Auth::user()->name }}</div>
                    <div class="sb-user-role">Principal</div>
                </div>
            </div>

            {{-- 2. Logout Button --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" style="background:none; border:none; color:#ff4d4d; cursor:pointer; padding: 10px; display:flex; align-items:center; gap:10px; width:100%; font-family:inherit;">
                    <svg viewBox="0 0 24 24" width="18" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- ── MAIN ── --}}
    <div class="main-wrap">
        <div class="topbar">
            <div class="topbar-title">@yield('page_title', 'LP System')</div>
            <div class="topbar-right">
                <div class="topbar-date">{{ now()->format('D, j M Y') }}</div>
                <div class="topbar-bell" style="position:relative;">
                    <svg viewBox="0 0 24 24">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="notif-dot"></span>
                </div>
            </div>
        </div>

        <div class="content-area">
            <div class="page-card">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- ── GLOBAL SWEETALERT ── --}}
    <script>
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#1a1a2e',
            });
        @endif
    </script>

</body>
</html>