{{-- resources/views/layouts/sidebar.blade.php --}}
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme elegant-sidebar">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                {{-- Logo SVG (biarkan sesuai logo Anda) --}}
                <svg width="25" viewBox="0 0 25 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.79,0.36 L3.39,7.44 C0.57,9.69 -0.38,12.47 0.55,15.79 ..." fill="#1e3a8a"/>
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase">
                PT.DIGITAL
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <!-- Projects -->
        <li class="menu-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <a href="{{ route('projects.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-briefcase"></i>
                <div>Projects</div>
            </a>
        </li>

        <!-- Home Group -->
        <li class="menu-item {{ request()->routeIs('hero.*','about.*','services.*','team-members.*','gallery.*','testimonials.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div>Home</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('about.*') ? 'active' : '' }}">
                    <a href="{{ route('about.index') }}" class="menu-link"><div>About</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <a href="{{ route('services.index') }}" class="menu-link"><div>Services</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('team-members.*') ? 'active' : '' }}">
                    <a href="{{ route('team-members.index') }}" class="menu-link"><div>Tenaga Kerja</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('gallery.*') ? 'active' : '' }}">
                    <a href="{{ route('gallery.index') }}" class="menu-link"><div>Gallery</div></a>
                </li>
                <li class="menu-item {{ request()->routeIs('testimonials.*') ? 'active' : '' }}">
                    <a href="{{ route('testimonials.index') }}" class="menu-link"><div>Testimoni</div></a>
                </li>
            </ul>
        </li>

        <!-- Sejarah -->
        <li class="menu-item {{ request()->routeIs('history.*') ? 'active' : '' }}">
            <a href="{{ route('history.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-time"></i>
                <div>Sejarah</div>
            </a>
        </li>

        <!-- Partners -->
        <li class="menu-item {{ request()->routeIs('partners.*') ? 'active' : '' }}">
            <a href="{{ route('partners.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Partners</div>
            </a>
        </li>

        <!-- Contact -->
        <li class="menu-item {{ request()->routeIs('contact.*') ? 'active' : '' }}">
            <a href="{{ route('contact.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-envelope"></i>
                <div>Contact</div>
            </a>
        </li>

        <!-- Media Sosial -->
        <li class="menu-item {{ request()->routeIs('social-media.*') ? 'active' : '' }}">
            <a href="{{ route('social-media.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-share-alt"></i>
                <div>Media Sosial</div>
            </a>
        </li>

        <!-- Divider -->
        <li class="menu-item">
            <div class="menu-divider mt-4"></div>
        </li>

        <!-- Logout -->
        <li class="menu-item">
            <form method="POST" action="{{ route('logout') }}" class="w-100">
                @csrf
                <button type="submit" class="menu-link w-100" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="menu-icon tf-icons bx bx-log-out"></i>
                    <div>Logout</div>
                </button>
            </form>
        </li>

    </ul>
</aside>

{{-- ===== Tambahkan CSS berikut di layout utama atau file CSS Anda ===== --}}
<style>
/* ===== Sidebar Modern White–Blue ===== */
.elegant-sidebar {
    background: #ffffff;
    border-right: 1px solid #e0e6ed;
    padding-top: 1rem;
    min-height: 100vh;
    transition: all 0.3s ease;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

/* Brand area */
.elegant-sidebar .app-brand {
    padding: 0 1rem 1rem;
    border-bottom: 1px solid #e0e6ed;
}
.elegant-sidebar .app-brand-text {
    color: #1e3a8a; /* biru tua */
    font-weight: 700;
    letter-spacing: 1px;
}

/* Menu item default */
.elegant-sidebar .menu-item a.menu-link {
    color: #334155; /* abu gelap */
    border-radius: 8px;
    margin: 4px 12px;
    padding: 10px 14px;
    transition: all 0.25s ease;
    display: flex;
    align-items: center;
}
.elegant-sidebar .menu-item a.menu-link i.menu-icon {
    font-size: 1.2rem;
    margin-right: 10px;
    color: #1e3a8a;
    transition: color 0.25s ease;
}

/* Hover effect */
.elegant-sidebar .menu-item a.menu-link:hover {
    background: #e0f2fe;        /* biru muda transparan */
    color: #1e40af;
}
.elegant-sidebar .menu-item a.menu-link:hover i.menu-icon {
    color: #1e40af;
}

/* Active route highlight */
.elegant-sidebar .menu-item.active > a.menu-link {
    background: linear-gradient(90deg,#1e40af,#3b82f6);
    color: #fff !important;
    font-weight: 600;
    box-shadow: 0 3px 6px rgba(59,130,246,0.3);
}
.elegant-sidebar .menu-item.active > a.menu-link i.menu-icon {
    color: #fff !important;
}

/* Submenu */
.elegant-sidebar .menu-sub .menu-item a.menu-link {
    padding-left: 36px;
    font-size: 0.95rem;
}

/* Divider */
.elegant-sidebar .menu-divider {
    border-top: 1px dashed #cbd5e1;
    margin: 1rem 0;
}
</style>
