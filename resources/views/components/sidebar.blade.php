<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}" title="Dashboard">
        <div class="sidebar-brand-icon">
            <img src="{{ asset((setting('logo')) ? '/storage/'.setting('logo') : 'dist/img/logo/logo2.png') }}" alt="SIDA BEBEK Logo" loading="lazy">
        </div>
        <div class="sidebar-brand-text mx-3">
            <span class="brand-text-main">SIDA</span>
            <span class="brand-text-sub">BEBEK</span>
        </div>
    </a>
    <hr class="sidebar-divider my-0">

    @can('dashboard')
    <x-nav-link 
        text="Dashboard" 
        icon="tachometer-alt" 
        url="{{ route('admin.dashboard') }}"
        active="{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}"
        tooltip="Dashboard utama"
    />

    <hr class="sidebar-divider mt-3 mb-0">
    @endcan
    
    @can('diagnosa')    
    <x-nav-link 
        text="Diagnosa" 
        icon="stethoscope" 
        url="{{ route('admin.diagnosa') }}"
        active="{{ request()->routeIs('admin.diagnosa') ? ' active' : '' }}"
        tooltip="Mulai diagnosa penyakit"
    />
    @endcan
    
    @can('riwayat-list')
    <x-nav-link 
        text="Riwayat Diagnosa" 
        icon="history" 
        url="{{ route('admin.riwayat.daftar') }}"
        active="{{ request()->routeIs('admin.riwayat.daftar') ? ' active' : '' }}"
        tooltip="Lihat riwayat diagnosa"
    />
    @endcan

    @can('member-list')
    <hr class="sidebar-divider mt-3 mb-0">
    
    <x-nav-link 
        text="Daftar User" 
        icon="users" 
        url="{{ route('admin.member') }}"
        active="{{ request()->routeIs('admin.member') ? ' active' : '' }}"
        tooltip="Kelola pengguna sistem"
    />
    @endcan

    @can('penyakit-list')
    <li class="nav-item{{ request()->routeIs('admin.penyakit') ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('admin.penyakit') }}" title="Kelola data penyakit">
            <i class="fas fa-fw fa-list"></i>
            <span>Daftar Penyakit</span>
        </a>
    </li>
    @endcan

    @can('gejala-list')
    <x-nav-link 
        text="Daftar Gejala" 
        icon="list-alt" 
        url="{{ route('admin.gejala') }}"
        active="{{ request()->routeIs('admin.gejala') ? ' active' : '' }}"
        tooltip="Kelola data gejala"
    />
    @endcan

    @can('rules-list')
    <x-nav-link 
        text="Basis Rules" 
        icon="brain" 
        url="{{ route('admin.rules', 1) }}"
        active="{{ request()->routeIs('admin.rules') ? ' active' : '' }}"
        tooltip="Kelola aturan diagnosa"
    />
    @endcan

    @role('Pengguna')  
    <x-nav-link 
        text="Petunjuk Pengguna" 
        icon="question-circle" 
        url="{{ route('admin.gejala.petunjuk') }}"
        active="{{ request()->routeIs('admin.gejala.petunjuk') ? ' active' : '' }}"
        tooltip="Panduan penggunaan sistem"
    />
    @endrole
    
    <hr class="sidebar-divider mb-0">

</ul>

<style>
/* Enhanced sidebar optimizations */
.sidebar {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Enhanced SIDA BEBEK Brand Styling */
.sidebar-brand {
    transition: all 0.3s ease;
    border-radius: 0.75rem;
    margin: 0.75rem;
    padding: 0.75rem;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    border: 1px solid rgba(102, 126, 234, 0.2);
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
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.sidebar-brand:hover::before {
    left: 100%;
}

.sidebar-brand:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
    transform: scale(1.02);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
}

.sidebar-brand-icon img {
    transition: transform 0.3s ease;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
}

.sidebar-brand:hover .sidebar-brand-icon img {
    transform: scale(1.1) rotate(5deg);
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
    color: #000000;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    letter-spacing: 0.1em;
    transition: all 0.3s ease;
    position: relative;
}

.brand-text-sub {
    font-size: 0.9rem;
    font-weight: 600;
    color: #333333;
    letter-spacing: 0.15em;
    margin-top: -2px;
    transition: all 0.3s ease;
    opacity: 0.9;
}

.sidebar-brand:hover .brand-text-main {
    color: #000000;
    transform: scale(1.05);
}

.sidebar-brand:hover .brand-text-sub {
    color: #000000;
    opacity: 1;
    transform: scale(1.05);
}

/* Pulse animation for brand icon */
@keyframes pulse-glow {
    0% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
    }
}

.sidebar-brand-icon {
    animation: pulse-glow 2s infinite;
    border-radius: 50%;
    padding: 0.25rem;
}

.sidebar .nav-item .nav-link {
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.sidebar .nav-item .nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 0;
    background: linear-gradient(90deg, rgba(102, 126, 234, 0.1), transparent);
    transition: width 0.3s ease;
}

.sidebar .nav-item .nav-link:hover::before {
    width: 100%;
}

.sidebar .nav-item .nav-link:hover {
    transform: translateX(5px);
    background-color: rgba(102, 126, 234, 0.1);
}

.sidebar .nav-item.active .nav-link {
    background: linear-gradient(90deg, #6777ef, #5a6fd8);
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.sidebar .nav-item.active .nav-link::before {
    display: none;
}

/* Tooltip styles */
.sidebar .nav-item .nav-link[title]:hover::after {
    content: attr(title);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
    white-space: nowrap;
    z-index: 1000;
    margin-left: 0.5rem;
    opacity: 0;
    animation: fadeIn 0.3s ease forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}

/* Responsive optimizations */
@media (max-width: 768px) {
    .sidebar .nav-item .nav-link[title]:hover::after {
        display: none;
    }
    
    .sidebar .nav-item .nav-link:hover {
        transform: none;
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

/* Loading optimization for images */
.sidebar-brand-icon img {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sidebar-brand-icon img[loading="lazy"] {
    opacity: 1;
}
</style>