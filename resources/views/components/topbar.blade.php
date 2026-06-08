<nav class="navbar navbar-expand navbar-light bg-navbar topbar mb-4 static-top">
    <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3" aria-label="Toggle sidebar">
        <i class="fa fa-bars"></i>
    </button>
    
    <ul class="navbar-nav ml-auto">
        <div class="topbar-divider d-none d-sm-block"></div>
        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline profile-name-modern">{{ Auth::user()->name }}</span>
                <img class="img-profile rounded-circle" src="{{ asset((auth()->user()->avatar) ? 'storage/'.auth()->user()->avatar : 'dist/img/boy.png') }}" alt="Profile" loading="lazy">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

<style>
/* Enhanced topbar optimizations */
.topbar {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    transition: all 0.3s ease;
}

.topbar .nav-item .nav-link {
    transition: all 0.3s ease;
    position: relative;
}

.topbar .nav-item .nav-link:hover {
    transform: translateY(-1px);
}

/* Notification badge animation */
.badge-counter {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

/* Dropdown animations */
.dropdown-menu {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    border-radius: 0.35rem;
}

.dropdown-item {
    transition: all 0.2s ease;
    border-radius: 0.25rem;
    margin: 0.125rem 0.5rem;
    padding: 0.5rem 0.75rem;
}

.dropdown-item:hover {
    background-color: rgba(102, 126, 234, 0.1);
    transform: translateX(3px);
}

/* User profile image optimization */
.img-profile {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.img-profile:hover {
    transform: scale(1.1);
    border-color: rgba(102, 126, 234, 0.3);
}

/* Responsive optimizations */
@media (max-width: 768px) {
    .topbar .nav-item .nav-link:hover {
        transform: none;
    }
    
    .dropdown-item:hover {
        transform: none;
    }
}

/* Loading states */
.img-profile {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.img-profile[src] {
    opacity: 1;
}

/* Icon circle enhancements */
.icon-circle {
    transition: all 0.3s ease;
}

.icon-circle:hover {
    transform: scale(1.1);
}

/* Modern profile name style */
.profile-name-modern {
    font-weight: bold;
    color: #222;
    font-size: 1.05rem;
    letter-spacing: 0.01em;
}
</style>