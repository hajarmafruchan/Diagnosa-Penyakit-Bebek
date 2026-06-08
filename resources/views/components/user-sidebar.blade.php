<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('user.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-user-md"></i>
        </div>
        <div class="sidebar-brand-text mx-3">
            <span class="brand-text-main">User</span>
            <span class="brand-text-sub">Panel</span>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('user.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Diagnosa
    </div>

    <!-- Nav Item - Diagnosa -->
    <li class="nav-item {{ request()->routeIs('user.diagnosa') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('user.diagnosa') }}">
            <i class="fas fa-fw fa-stethoscope"></i>
            <span>Diagnosa Baru</span>
        </a>
    </li>

    <!-- Nav Item - Riwayat -->
    <li class="nav-item {{ request()->routeIs('user.history') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('user.history') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Diagnosa</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Akun
    </div>

    <!-- Nav Item - Profile -->
    <li class="nav-item {{ request()->routeIs('user.profile') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('user.profile') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Profil Saya</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>

<style>
/* Enhanced user sidebar styling */
.sidebar {
    transition: all 0.3s ease;
}

/* Enhanced User Panel Brand Styling */
.sidebar-brand {
    transition: all 0.3s ease;
    border-radius: 0.75rem;
    margin: 0.75rem;
    padding: 0.75rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.sidebar-brand::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.5s ease;
}

.sidebar-brand:hover::before {
    left: 100%;
}

.sidebar-brand:hover {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.1) 100%);
    transform: scale(1.02);
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
}

.sidebar-brand-icon {
    animation: pulse-glow-white 2s infinite;
    border-radius: 50%;
    padding: 0.25rem;
    transition: all 0.3s ease;
}

.sidebar-brand:hover .sidebar-brand-icon {
    transform: scale(1.1) rotate(-5deg);
}

.sidebar-brand-icon i {
    transition: all 0.3s ease;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
}

/* Enhanced Brand Text Styling */
.sidebar-brand-text {
    display: flex;
    flex-direction: column;
    align-items: center;
    line-height: 1;
}

.brand-text-main {
    font-size: 1.25rem;
    font-weight: 800;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
    letter-spacing: 0.1em;
    transition: all 0.3s ease;
    position: relative;
}

.brand-text-sub {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
    letter-spacing: 0.15em;
    margin-top: -2px;
    transition: all 0.3s ease;
    opacity: 0.9;
}

.sidebar-brand:hover .brand-text-main {
    background: linear-gradient(135deg, #ffffff 0%, #e9ecef 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transform: scale(1.05);
}

.sidebar-brand:hover .brand-text-sub {
    color: #ffffff;
    opacity: 1;
    transform: scale(1.05);
}

/* Pulse animation for brand icon */
@keyframes pulse-glow-white {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
    }
}

.sidebar .nav-item {
    transition: all 0.3s ease;
}

.sidebar .nav-item:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateX(5px);
}

.sidebar .nav-item.active {
    background: rgba(255, 255, 255, 0.2);
    border-left: 4px solid #fff;
}

.sidebar .nav-link {
    transition: all 0.3s ease;
    padding: 0.75rem 1rem;
}

.sidebar .nav-link:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, 0.1);
}

.sidebar .nav-link i {
    transition: all 0.3s ease;
}

.sidebar .nav-item:hover .nav-link i {
    transform: scale(1.1);
}

.sidebar-heading {
    font-size: 0.8rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: rgba(255, 255, 255, 0.7);
    padding: 0.5rem 1rem;
    margin-top: 1rem;
}

#sidebarToggle {
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.7);
}

#sidebarToggle:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    transform: scale(1.1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .sidebar .nav-item:hover {
        transform: none;
    }
    
    .sidebar .nav-link {
        padding: 0.5rem 1rem;
    }
    
    .sidebar-brand {
        margin: 0.5rem;
        padding: 0.5rem;
    }
    
    .brand-text-main {
        font-size: 1.1rem;
    }
    
    .brand-text-sub {
        font-size: 0.8rem;
    }
}
</style> 